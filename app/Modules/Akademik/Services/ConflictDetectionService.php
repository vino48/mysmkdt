<?php

namespace App\Modules\Akademik\Services;

use App\Models\Schedule;
use App\Models\TimeSlot;
use Illuminate\Support\Collection;

class ConflictDetectionService
{
    /**
     * Check all conflicts for a schedule
     */
    public function checkScheduleConflicts(array $scheduleData, ?int $excludeScheduleId = null): array
    {
        $conflicts = [];

        // 1. Teacher conflict (guru mengajar di 2 kelas di waktu yang sama)
        $teacherConflict = $this->checkTeacherConflict(
            $scheduleData['teacher_id'],
            $scheduleData['time_slot_id'],
            $scheduleData['academic_year_id'],
            $excludeScheduleId
        );
        if ($teacherConflict) {
            $conflicts[] = $teacherConflict;
        }

        // 2. Class conflict (kelas punya 2 pelajaran di waktu yang sama)
        $classConflict = $this->checkClassConflict(
            $scheduleData['class_id'],
            $scheduleData['time_slot_id'],
            $scheduleData['academic_year_id'],
            $excludeScheduleId
        );
        if ($classConflict) {
            $conflicts[] = $classConflict;
        }

        // 3. Room conflict (ruangan dipakai 2 kelas di waktu yang sama)
        if (isset($scheduleData['ruang_kelas']) && $scheduleData['ruang_kelas']) {
            $roomConflict = $this->checkRoomConflict(
                $scheduleData['ruang_kelas'],
                $scheduleData['time_slot_id'],
                $scheduleData['academic_year_id'],
                $excludeScheduleId
            );
            if ($roomConflict) {
                $conflicts[] = $roomConflict;
            }
        }

        // 4. Workload allocation check (apakah ada alokasi untuk kombinasi ini)
        if (isset($scheduleData['workload_allocation_id'])) {
            $allocationConflict = $this->checkWorkloadAllocationConflict(
                $scheduleData['workload_allocation_id'],
                $scheduleData['teacher_id'],
                $scheduleData['subject_id'],
                $scheduleData['class_id']
            );
            if ($allocationConflict) {
                $conflicts[] = $allocationConflict;
            }
        }

        return $conflicts;
    }

    /**
     * Check teacher conflict
     */
    protected function checkTeacherConflict(int $teacherId, int $timeSlotId, int $academicYearId, ?int $excludeScheduleId = null): ?array
    {
        $existing = Schedule::where('teacher_id', $teacherId)
            ->where('time_slot_id', $timeSlotId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->when($excludeScheduleId, fn($q) => $q->where('id', '!=', $excludeScheduleId))
            ->with(['subject', 'classRoom', 'timeSlot'])
            ->first();

        if ($existing) {
            return [
                'type' => 'teacher_conflict',
                'severity' => 'error',
                'message' => 'Guru sudah mengajar di waktu yang sama',
                'details' => [
                    'teacher_id' => $teacherId,
                    'time_slot_id' => $timeSlotId,
                    'existing_schedule' => [
                        'id' => $existing->id,
                        'subject' => $existing->subject->nama_mapel ?? 'N/A',
                        'class' => $existing->classRoom->nama_kelas ?? 'N/A',
                        'time' => $existing->timeSlot->getTimeRange() ?? 'N/A',
                    ],
                ],
            ];
        }

        return null;
    }

    /**
     * Check class conflict
     */
    protected function checkClassConflict(int $classId, int $timeSlotId, int $academicYearId, ?int $excludeScheduleId = null): ?array
    {
        $existing = Schedule::where('class_id', $classId)
            ->where('time_slot_id', $timeSlotId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->when($excludeScheduleId, fn($q) => $q->where('id', '!=', $excludeScheduleId))
            ->with(['subject', 'teacher', 'timeSlot'])
            ->first();

        if ($existing) {
            return [
                'type' => 'class_conflict',
                'severity' => 'error',
                'message' => 'Kelas sudah ada pelajaran di waktu yang sama',
                'details' => [
                    'class_id' => $classId,
                    'time_slot_id' => $timeSlotId,
                    'existing_schedule' => [
                        'id' => $existing->id,
                        'subject' => $existing->subject->nama_mapel ?? 'N/A',
                        'teacher' => $existing->teacher->nama_lengkap ?? 'N/A',
                        'time' => $existing->timeSlot->getTimeRange() ?? 'N/A',
                    ],
                ],
            ];
        }

        return null;
    }

    /**
     * Check room conflict
     */
    protected function checkRoomConflict(string $room, int $timeSlotId, int $academicYearId, ?int $excludeScheduleId = null): ?array
    {
        $existing = Schedule::where('ruang_kelas', $room)
            ->where('time_slot_id', $timeSlotId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->when($excludeScheduleId, fn($q) => $q->where('id', '!=', $excludeScheduleId))
            ->with(['subject', 'classRoom', 'teacher', 'timeSlot'])
            ->first();

        if ($existing) {
            return [
                'type' => 'room_conflict',
                'severity' => 'warning',
                'message' => 'Ruangan sudah dipakai di waktu yang sama',
                'details' => [
                    'room' => $room,
                    'time_slot_id' => $timeSlotId,
                    'existing_schedule' => [
                        'id' => $existing->id,
                        'subject' => $existing->subject->nama_mapel ?? 'N/A',
                        'class' => $existing->classRoom->nama_kelas ?? 'N/A',
                        'teacher' => $existing->teacher->nama_lengkap ?? 'N/A',
                        'time' => $existing->timeSlot->getTimeRange() ?? 'N/A',
                    ],
                ],
            ];
        }

        return null;
    }

    /**
     * Check workload allocation conflict
     */
    protected function checkWorkloadAllocationConflict(int $allocationId, int $teacherId, int $subjectId, int $classId): ?array
    {
        $allocation = \App\Models\TeacherWorkloadAllocation::find($allocationId);

        if (!$allocation) {
            return [
                'type' => 'allocation_not_found',
                'severity' => 'error',
                'message' => 'Alokasi jam mengajar tidak ditemukan',
            ];
        }

        if ($allocation->teacher_id != $teacherId || 
            $allocation->subject_id != $subjectId || 
            $allocation->class_room_id != $classId) {
            return [
                'type' => 'allocation_mismatch',
                'severity' => 'error',
                'message' => 'Data jadwal tidak sesuai dengan alokasi jam mengajar',
                'details' => [
                    'allocation' => [
                        'teacher_id' => $allocation->teacher_id,
                        'subject_id' => $allocation->subject_id,
                        'class_id' => $allocation->class_room_id,
                    ],
                    'schedule' => [
                        'teacher_id' => $teacherId,
                        'subject_id' => $subjectId,
                        'class_id' => $classId,
                    ],
                ],
            ];
        }

        return null;
    }

    /**
     * Get available time slots for a teacher on a specific day
     */
    public function getAvailableTimeSlotsForTeacher(int $teacherId, int $dayOfWeek, int $academicYearId): Collection
    {
        $allSlots = TimeSlot::where('academic_year_id', $academicYearId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_break', false)
            ->where('is_active', true)
            ->orderBy('slot_number')
            ->get();

        $busySlotIds = Schedule::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->whereHas('timeSlot', function ($q) use ($dayOfWeek) {
                $q->where('day_of_week', $dayOfWeek);
            })
            ->pluck('time_slot_id')
            ->toArray();

        return $allSlots->filter(fn($slot) => !in_array($slot->id, $busySlotIds));
    }

    /**
     * Get available time slots for a class on a specific day
     */
    public function getAvailableTimeSlotsForClass(int $classId, int $dayOfWeek, int $academicYearId): Collection
    {
        $allSlots = TimeSlot::where('academic_year_id', $academicYearId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_break', false)
            ->where('is_active', true)
            ->orderBy('slot_number')
            ->get();

        $busySlotIds = Schedule::where('class_id', $classId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->whereHas('timeSlot', function ($q) use ($dayOfWeek) {
                $q->where('day_of_week', $dayOfWeek);
            })
            ->pluck('time_slot_id')
            ->toArray();

        return $allSlots->filter(fn($slot) => !in_array($slot->id, $busySlotIds));
    }

    /**
     * Get all conflicts for an academic year
     */
    public function getAllConflicts(int $academicYearId): array
    {
        $schedules = Schedule::where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->get();

        $conflicts = [];

        foreach ($schedules as $schedule) {
            $scheduleConflicts = $this->checkScheduleConflicts([
                'teacher_id' => $schedule->teacher_id,
                'class_id' => $schedule->class_id,
                'subject_id' => $schedule->subject_id,
                'time_slot_id' => $schedule->time_slot_id,
                'academic_year_id' => $schedule->academic_year_id,
                'ruang_kelas' => $schedule->ruang_kelas,
            ], $schedule->id);

            if (!empty($scheduleConflicts)) {
                $conflicts[] = [
                    'schedule_id' => $schedule->id,
                    'conflicts' => $scheduleConflicts,
                ];
            }
        }

        return $conflicts;
    }

    /**
     * Suggest best time slot for a schedule
     */
    public function suggestTimeSlot(int $teacherId, int $classId, int $dayOfWeek, int $academicYearId): ?TimeSlot
    {
        $teacherAvailable = $this->getAvailableTimeSlotsForTeacher($teacherId, $dayOfWeek, $academicYearId);
        $classAvailable = $this->getAvailableTimeSlotsForClass($classId, $dayOfWeek, $academicYearId);

        // Find intersection (slots available for both teacher and class)
        $available = $teacherAvailable->filter(function ($slot) use ($classAvailable) {
            return $classAvailable->contains('id', $slot->id);
        });

        // Return first available slot
        return $available->first();
    }

    /**
     * Check if allocation hours are fulfilled
     */
    public function checkAllocationFulfillment(int $allocationId): array
    {
        $allocation = \App\Models\TeacherWorkloadAllocation::with('schedules')->find($allocationId);

        if (!$allocation) {
            return [
                'fulfilled' => false,
                'message' => 'Alokasi tidak ditemukan',
            ];
        }

        $scheduledHours = $allocation->schedules()
            ->whereIn('status', ['draft', 'published'])
            ->count();

        $allocatedHours = $allocation->allocated_hours;

        return [
            'fulfilled' => $scheduledHours >= $allocatedHours,
            'scheduled_hours' => $scheduledHours,
            'allocated_hours' => $allocatedHours,
            'remaining_hours' => max(0, $allocatedHours - $scheduledHours),
            'percentage' => $allocatedHours > 0 ? round(($scheduledHours / $allocatedHours) * 100, 2) : 0,
        ];
    }
}
