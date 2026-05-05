<?php

namespace App\Modules\Akademik\Services;

use App\Models\Schedule;
use App\Models\TeacherWorkloadAllocation;
use App\Models\TimeSlot;
use Illuminate\Support\Facades\DB;

class ScheduleBuilderService
{
    protected ConflictDetectionService $conflictService;

    public function __construct(ConflictDetectionService $conflictService)
    {
        $this->conflictService = $conflictService;
    }

    /**
     * Get allocations ready for scheduling
     */
    public function getReadyAllocations(int $academicYearId): array
    {
        $allocations = TeacherWorkloadAllocation::with(['teacher', 'subject', 'classRoom'])
            ->where('academic_year_id', $academicYearId)
            ->where('status', 'active')
            ->where('allocation_type', 'regular')
            ->get();

        $result = [];

        foreach ($allocations as $allocation) {
            $fulfillment = $this->conflictService->checkAllocationFulfillment($allocation->id);

            $result[] = [
                'allocation' => $allocation,
                'fulfillment' => $fulfillment,
                'scheduled_count' => $fulfillment['scheduled_hours'],
                'remaining_count' => $fulfillment['remaining_hours'],
            ];
        }

        return $result;
    }

    /**
     * Create schedule from allocation
     */
    public function createScheduleFromAllocation(array $data): array
    {
        // Validate allocation exists and is active
        $allocation = TeacherWorkloadAllocation::find($data['workload_allocation_id']);

        if (!$allocation || $allocation->status !== 'active') {
            return [
                'success' => false,
                'message' => 'Alokasi tidak valid atau belum aktif',
            ];
        }

        // Check conflicts
        $scheduleData = [
            'teacher_id' => $allocation->teacher_id,
            'class_id' => $allocation->class_room_id,
            'subject_id' => $allocation->subject_id,
            'time_slot_id' => $data['time_slot_id'],
            'academic_year_id' => $allocation->academic_year_id,
            'ruang_kelas' => $data['ruang_kelas'] ?? null,
            'workload_allocation_id' => $allocation->id,
        ];

        $conflicts = $this->conflictService->checkScheduleConflicts($scheduleData);
        $hasError = collect($conflicts)->where('severity', 'error')->isNotEmpty();

        if ($hasError) {
            return [
                'success' => false,
                'message' => 'Terjadi konflik',
                'conflicts' => $conflicts,
            ];
        }

        // Get time slot info
        $timeSlot = TimeSlot::find($data['time_slot_id']);

        // Create schedule
        DB::beginTransaction();
        try {
            $schedule = Schedule::create([
                'academic_year_id' => $allocation->academic_year_id,
                'class_id' => $allocation->class_room_id,
                'subject_id' => $allocation->subject_id,
                'teacher_id' => $allocation->teacher_id,
                'workload_allocation_id' => $allocation->id,
                'time_slot_id' => $data['time_slot_id'],
                'hari' => $timeSlot->getDayName(),
                'jam_ke' => $timeSlot->slot_number,
                'jam_mulai' => $timeSlot->start_time,
                'jam_selesai' => $timeSlot->end_time,
                'ruang_kelas' => $data['ruang_kelas'] ?? null,
                'schedule_type' => 'regular',
                'status' => 'draft',
                'is_active' => true,
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Jadwal berhasil dibuat',
                'schedule' => $schedule->load(['teacher', 'subject', 'classRoom', 'timeSlot']),
                'conflicts' => $conflicts, // warnings only
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal membuat jadwal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Bulk create schedules
     */
    public function bulkCreateSchedules(array $schedules): array
    {
        $created = [];
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($schedules as $index => $scheduleData) {
                $result = $this->createScheduleFromAllocation($scheduleData);

                if ($result['success']) {
                    $created[] = $result['schedule'];
                } else {
                    $errors[] = [
                        'index' => $index,
                        'data' => $scheduleData,
                        'message' => $result['message'],
                        'conflicts' => $result['conflicts'] ?? [],
                    ];
                }
            }

            if (empty($errors)) {
                DB::commit();
            } else {
                DB::rollBack();
            }

            return [
                'success' => empty($errors),
                'created' => $created,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal membuat jadwal: ' . $e->getMessage(),
                'created' => [],
                'errors' => $errors,
            ];
        }
    }

    /**
     * Auto-generate schedules for an allocation
     */
    public function autoGenerateSchedules(int $allocationId): array
    {
        $allocation = TeacherWorkloadAllocation::find($allocationId);

        if (!$allocation || $allocation->status !== 'active') {
            return [
                'success' => false,
                'message' => 'Alokasi tidak valid',
            ];
        }

        $fulfillment = $this->conflictService->checkAllocationFulfillment($allocationId);
        $remainingHours = $fulfillment['remaining_hours'];

        if ($remainingHours <= 0) {
            return [
                'success' => false,
                'message' => 'Alokasi sudah terpenuhi',
            ];
        }

        $created = [];
        $errors = [];

        DB::beginTransaction();
        try {
            // Get max consecutive slots for this subject
            $maxConsecutive = $allocation->subject->max_consecutive_slots ?? 2;

            // Try to distribute across days, respecting teacher availability
            for ($day = 1; $day <= 6 && count($created) < $remainingHours; $day++) {
                // Use enhanced method that checks teacher availability
                $availableSlots = $this->conflictService->getAvailableTimeSlotsWithAvailability(
                    $allocation->teacher_id,
                    $allocation->class_room_id,
                    $day,
                    $allocation->academic_year_id
                );

                // Try to place consecutive slots if needed
                $slotsToPlace = min($maxConsecutive, $remainingHours - count($created));
                $consecutiveGroup = null;

                foreach ($availableSlots->take($slotsToPlace) as $idx => $slot) {
                    $result = $this->createScheduleFromAllocation([
                        'workload_allocation_id' => $allocationId,
                        'time_slot_id' => $slot->id,
                    ]);

                    if ($result['success']) {
                        $created[] = $result['schedule'];

                        // Mark consecutive group
                        if ($slotsToPlace > 1 && !$consecutiveGroup) {
                            $consecutiveGroup = uniqid('cg_');
                        }
                        if ($consecutiveGroup) {
                            $result['schedule']->update([
                                'consecutive_group_id' => $consecutiveGroup,
                                'consecutive_order' => $idx + 1,
                            ]);
                        }
                    } else {
                        $errors[] = $result;
                        break; // Stop trying consecutive on this day
                    }
                }
            }

            if (!empty($created)) {
                DB::commit();
                return [
                    'success' => true,
                    'message' => count($created) . ' jadwal berhasil dibuat',
                    'created' => $created,
                    'errors' => $errors,
                ];
            } else {
                DB::rollBack();
                return [
                    'success' => false,
                    'message' => 'Tidak ada slot yang tersedia',
                    'errors' => $errors,
                ];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal generate jadwal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get schedule grid for display
     */
    public function getScheduleGrid(int $academicYearId, ?int $classId = null, ?int $teacherId = null): array
    {
        $query = Schedule::with(['teacher', 'subject', 'classRoom', 'timeSlot', 'workloadAllocation'])
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published']);

        if ($classId) {
            $query->where('class_id', $classId);
        }

        if ($teacherId) {
            $query->where('teacher_id', $teacherId);
        }

        $schedules = $query->get();

        // Group by day and time slot
        $grid = [];
        for ($day = 1; $day <= 6; $day++) {
            $daySchedules = $schedules->filter(function ($schedule) use ($day) {
                return $schedule->timeSlot && $schedule->timeSlot->day_of_week == $day;
            });

            $grid[$day] = [
                'day_name' => $this->getDayName($day),
                'schedules' => $daySchedules->groupBy('time_slot_id'),
            ];
        }

        return $grid;
    }

    /**
     * Publish schedules
     */
    public function publishSchedules(int $academicYearId, ?array $scheduleIds = null): array
    {
        $query = Schedule::where('academic_year_id', $academicYearId)
            ->where('status', 'draft');

        if ($scheduleIds) {
            $query->whereIn('id', $scheduleIds);
        }

        // Check conflicts before publishing
        $schedules = $query->get();
        $conflicts = [];

        foreach ($schedules as $schedule) {
            $scheduleConflicts = $this->conflictService->checkScheduleConflicts([
                'teacher_id' => $schedule->teacher_id,
                'class_id' => $schedule->class_id,
                'subject_id' => $schedule->subject_id,
                'time_slot_id' => $schedule->time_slot_id,
                'academic_year_id' => $schedule->academic_year_id,
                'ruang_kelas' => $schedule->ruang_kelas,
            ], $schedule->id);

            $hasError = collect($scheduleConflicts)->where('severity', 'error')->isNotEmpty();

            if ($hasError) {
                $conflicts[] = [
                    'schedule_id' => $schedule->id,
                    'conflicts' => $scheduleConflicts,
                ];
            }
        }

        if (!empty($conflicts)) {
            return [
                'success' => false,
                'message' => 'Tidak dapat publish karena ada konflik',
                'conflicts' => $conflicts,
            ];
        }

        // Publish
        DB::beginTransaction();
        try {
            $count = $query->update([
                'status' => 'published',
                'published_by' => auth()->id(),
                'published_at' => now(),
                'effective_date' => now()->startOfDay(),
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => "{$count} jadwal berhasil dipublikasi",
                'count' => $count,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal publish jadwal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Move schedule to different time slot
     */
    public function moveSchedule(int $scheduleId, int $newTimeSlotId): array
    {
        $schedule = Schedule::find($scheduleId);

        if (!$schedule) {
            return [
                'success' => false,
                'message' => 'Jadwal tidak ditemukan',
            ];
        }

        if ($schedule->status === 'published') {
            return [
                'success' => false,
                'message' => 'Tidak dapat memindahkan jadwal yang sudah dipublikasi',
            ];
        }

        // Check conflicts at new time slot
        $conflicts = $this->conflictService->checkScheduleConflicts([
            'teacher_id' => $schedule->teacher_id,
            'class_id' => $schedule->class_id,
            'subject_id' => $schedule->subject_id,
            'time_slot_id' => $newTimeSlotId,
            'academic_year_id' => $schedule->academic_year_id,
            'ruang_kelas' => $schedule->ruang_kelas,
        ], $schedule->id);

        $hasError = collect($conflicts)->where('severity', 'error')->isNotEmpty();

        if ($hasError) {
            return [
                'success' => false,
                'message' => 'Tidak dapat memindahkan karena ada konflik',
                'conflicts' => $conflicts,
            ];
        }

        // Move
        $newTimeSlot = TimeSlot::find($newTimeSlotId);

        DB::beginTransaction();
        try {
            $schedule->update([
                'time_slot_id' => $newTimeSlotId,
                'hari' => $newTimeSlot->getDayName(),
                'jam_ke' => $newTimeSlot->slot_number,
                'jam_mulai' => $newTimeSlot->start_time,
                'jam_selesai' => $newTimeSlot->end_time,
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Jadwal berhasil dipindahkan',
                'schedule' => $schedule->fresh()->load(['teacher', 'subject', 'classRoom', 'timeSlot']),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal memindahkan jadwal: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get day name
     */
    protected function getDayName(int $day): string
    {
        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        return $days[$day] ?? 'Unknown';
    }

    /**
     * Get schedule statistics
     */
    public function getScheduleStatistics(int $academicYearId): array
    {
        $totalAllocations = TeacherWorkloadAllocation::where('academic_year_id', $academicYearId)
            ->where('status', 'active')
            ->where('allocation_type', 'regular')
            ->sum('allocated_hours');

        $totalScheduled = Schedule::where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->count();

        $published = Schedule::where('academic_year_id', $academicYearId)
            ->where('status', 'published')
            ->count();

        $draft = Schedule::where('academic_year_id', $academicYearId)
            ->where('status', 'draft')
            ->count();

        $conflicts = count($this->conflictService->getAllConflicts($academicYearId));

        return [
            'total_allocations' => $totalAllocations,
            'total_scheduled' => $totalScheduled,
            'published' => $published,
            'draft' => $draft,
            'remaining' => max(0, $totalAllocations - $totalScheduled),
            'percentage' => $totalAllocations > 0 ? round(($totalScheduled / $totalAllocations) * 100, 2) : 0,
            'conflicts' => $conflicts,
        ];
    }
}
