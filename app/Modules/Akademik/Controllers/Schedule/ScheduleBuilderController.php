<?php

namespace App\Modules\Akademik\Controllers\Schedule;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Schedule;
use App\Models\TeacherWorkloadAllocation;
use App\Models\TimeSlot;
use App\Models\User;
use App\Modules\Akademik\Services\ConflictDetectionService;
use App\Modules\Akademik\Services\ScheduleBuilderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleBuilderController extends Controller
{
    protected ScheduleBuilderService $builderService;
    protected ConflictDetectionService $conflictService;

    public function __construct(
        ScheduleBuilderService $builderService,
        ConflictDetectionService $conflictService
    ) {
        $this->builderService = $builderService;
        $this->conflictService = $conflictService;
    }

    /**
     * Schedule builder dashboard
     */
    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);
        $semester = $request->get('semester', 1);
        $classId = $request->get('class_id');
        $teacherId = $request->get('teacher_id');

        // If AJAX request, return JSON
        if ($request->wantsJson() || $request->ajax()) {
            $grid = $this->builderService->getScheduleGrid(
                $academicYearId,
                $semester,
                $classId,
                $teacherId
            );

            $statistics = $this->builderService->getScheduleStatistics(
                $academicYearId,
                $semester
            );

            return response()->json([
                'grid' => $grid,
                'statistics' => $statistics,
                'schedules' => $grid['schedules'] ?? [],
            ]);
        }

        // Otherwise, return view
        $selectedAcademicYear = AcademicYear::find($academicYearId) ?? AcademicYear::where('is_active', true)->first();
        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $classRooms = ClassRoom::orderBy('nama_kelas')->get();
        $timeSlots = TimeSlot::orderBy('order')->get();

        return view('akademik.schedule-builder.index', compact(
            'selectedAcademicYear',
            'academicYears',
            'classRooms',
            'timeSlots'
        ));
    }

    /**
     * Create schedule from allocation
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'workload_allocation_id' => 'required|exists:teacher_workload_allocations,id',
            'time_slot_id' => 'required|exists:time_slots,id',
            'ruang_kelas' => 'nullable|string|max:50',
        ]);

        $result = $this->builderService->createScheduleFromAllocation($validated);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'schedule' => $result['schedule'],
                'conflicts' => $result['conflicts'] ?? [],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
            'conflicts' => $result['conflicts'] ?? [],
        ], 422);
    }

    /**
     * Move schedule to different time slot
     */
    public function move(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'time_slot_id' => 'required|exists:time_slots,id',
        ]);

        $result = $this->builderService->moveSchedule($schedule->id, $validated['time_slot_id']);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'schedule' => $result['schedule'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
            'conflicts' => $result['conflicts'] ?? [],
        ], 422);
    }

    /**
     * Delete schedule
     */
    public function destroy(Schedule $schedule)
    {
        if ($schedule->status === 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghapus jadwal yang sudah dipublikasi',
            ], 422);
        }

        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jadwal berhasil dihapus',
        ]);
    }

    /**
     * Auto-generate schedules for allocation
     */
    public function autoGenerate(Request $request)
    {
        $validated = $request->validate([
            'allocation_id' => 'required|exists:teacher_workload_allocations,id',
        ]);

        $result = $this->builderService->autoGenerateSchedules($validated['allocation_id']);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'created' => $result['created'],
                'errors' => $result['errors'] ?? [],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
            'errors' => $result['errors'] ?? [],
        ], 422);
    }

    /**
     * Check conflicts
     */
    public function checkConflicts(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'time_slot_id' => 'required|exists:time_slots,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'ruang_kelas' => 'nullable|string',
            'schedule_id' => 'nullable|exists:schedules,id',
        ]);

        $conflicts = $this->conflictService->checkScheduleConflicts(
            $validated,
            $validated['schedule_id'] ?? null
        );

        return response()->json([
            'has_conflict' => !empty($conflicts),
            'conflicts' => $conflicts,
        ]);
    }

    /**
     * Get available time slots
     */
    public function getAvailableSlots(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id',
            'day_of_week' => 'required|integer|min:1|max:6',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $teacherAvailable = $this->conflictService->getAvailableTimeSlotsForTeacher(
            $validated['teacher_id'],
            $validated['day_of_week'],
            $validated['academic_year_id']
        );

        $classAvailable = $this->conflictService->getAvailableTimeSlotsForClass(
            $validated['class_id'],
            $validated['day_of_week'],
            $validated['academic_year_id']
        );

        // Find intersection
        $available = $teacherAvailable->filter(function ($slot) use ($classAvailable) {
            return $classAvailable->contains('id', $slot->id);
        });

        return response()->json([
            'available_slots' => $available->values(),
            'teacher_available' => $teacherAvailable->values(),
            'class_available' => $classAvailable->values(),
        ]);
    }

    /**
     * Publish schedules
     */
    public function publish(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'schedule_ids' => 'nullable|array',
            'schedule_ids.*' => 'exists:schedules,id',
        ]);

        $result = $this->builderService->publishSchedules(
            $validated['academic_year_id'],
            $validated['schedule_ids'] ?? null
        );

        if ($result['success']) {
            return back()->with('success', $result['message']);
        }

        return back()
            ->with('error', $result['message'])
            ->with('conflicts', $result['conflicts'] ?? []);
    }

    /**
     * Get allocation details
     */
    public function getAllocationDetails(TeacherWorkloadAllocation $allocation)
    {
        $fulfillment = $this->conflictService->checkAllocationFulfillment($allocation->id);

        return response()->json([
            'allocation' => $allocation->load(['teacher', 'subject', 'classRoom']),
            'fulfillment' => $fulfillment,
            'schedules' => $allocation->schedules()
                ->with(['timeSlot'])
                ->whereIn('status', ['draft', 'published'])
                ->get(),
        ]);
    }

    /**
     * Get allocations for class (for schedule builder)
     * Returns APPROVED/ACTIVE allocations that can be scheduled
     */
    public function getAllocations(Request $request)
    {
        $classRoomId = $request->get('class_room_id');
        $academicYearId = $request->get('academic_year_id');

        if (!$classRoomId || !$academicYearId) {
            return response()->json([
                'success' => false,
                'message' => 'class_room_id dan academic_year_id harus diisi',
                'allocations' => []
            ], 400);
        }

        // Get allocations that are APPROVED or ACTIVE (ready to be scheduled)
        $allocations = TeacherWorkloadAllocation::with(['teacher', 'subject', 'classRoom'])
            ->where('class_room_id', $classRoomId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['approved', 'active']) // Only approved/active can be scheduled
            ->get();

        return response()->json([
            'success' => true,
            'allocations' => $allocations
        ]);
    }

    /**
     * Save schedule from drag & drop
     */
    public function saveSchedule(Request $request)
    {
        $validated = $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'schedule' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $created = 0;
            $errors = [];

            foreach ($validated['schedule'] as $day => $slots) {
                foreach ($slots as $slotId => $data) {
                    // Check if schedule already exists
                    $existing = Schedule::where('class_room_id', $validated['class_room_id'])
                        ->where('time_slot_id', $slotId)
                        ->where('day', $day)
                        ->where('academic_year_id', $validated['academic_year_id'])
                        ->first();

                    if ($existing) {
                        // Update existing
                        $existing->update([
                            'workload_allocation_id' => $data['allocationId'],
                        ]);
                    } else {
                        // Create new
                        Schedule::create([
                            'workload_allocation_id' => $data['allocationId'],
                            'time_slot_id' => $slotId,
                            'day' => $day,
                            'class_room_id' => $validated['class_room_id'],
                            'academic_year_id' => $validated['academic_year_id'],
                            'status' => 'draft',
                        ]);
                    }
                    $created++;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "$created jadwal berhasil disimpan",
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan jadwal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk create schedules
     */
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'schedules' => 'required|array',
            'schedules.*.workload_allocation_id' => 'required|exists:teacher_workload_allocations,id',
            'schedules.*.time_slot_id' => 'required|exists:time_slots,id',
            'schedules.*.ruang_kelas' => 'nullable|string|max:50',
        ]);

        $result = $this->builderService->bulkCreateSchedules($validated['schedules']);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => count($result['created']) . ' jadwal berhasil dibuat',
                'created' => $result['created'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Beberapa jadwal gagal dibuat',
            'created' => $result['created'],
            'errors' => $result['errors'],
        ], 422);
    }

    /**
     * Copy allocations from previous semester
     * Useful when school uses same schedule for whole year
     */
    public function copyAllocationsFromPreviousSemester(Request $request)
    {
        $validated = $request->validate([
            'from_academic_year_id' => 'required|exists:academic_years,id',
            'to_academic_year_id' => 'required|exists:academic_years,id',
        ]);

        DB::beginTransaction();
        try {
            $fromYear = AcademicYear::findOrFail($validated['from_academic_year_id']);
            $toYear = AcademicYear::findOrFail($validated['to_academic_year_id']);

            // Get all allocations from previous semester
            $allocations = TeacherWorkloadAllocation::where('academic_year_id', $fromYear->id)
                ->whereIn('status', ['approved', 'active'])
                ->get();

            if ($allocations->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada alokasi yang bisa disalin dari semester sebelumnya',
                ], 422);
            }

            $copied = 0;
            $skipped = 0;
            $errors = [];

            foreach ($allocations as $allocation) {
                // Check if allocation already exists in target semester
                $exists = TeacherWorkloadAllocation::where('academic_year_id', $toYear->id)
                    ->where('teacher_id', $allocation->teacher_id)
                    ->where('subject_id', $allocation->subject_id)
                    ->where('class_room_id', $allocation->class_room_id)
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                // Copy allocation
                TeacherWorkloadAllocation::create([
                    'academic_year_id' => $toYear->id,
                    'teacher_id' => $allocation->teacher_id,
                    'subject_id' => $allocation->subject_id,
                    'class_room_id' => $allocation->class_room_id,
                    'allocated_hours' => $allocation->allocated_hours,
                    'allocation_type' => $allocation->allocation_type,
                    'status' => 'approved', // Auto approve
                    'notes' => 'Disalin dari ' . $fromYear->full_label,
                    'created_by' => auth()->id(),
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);

                $copied++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "$copied alokasi berhasil disalin, $skipped dilewati (sudah ada)",
                'copied' => $copied,
                'skipped' => $skipped,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyalin alokasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Copy schedules from previous semester
     * Useful when school uses same schedule for whole year
     */
    public function copySchedulesFromPreviousSemester(Request $request)
    {
        $validated = $request->validate([
            'from_academic_year_id' => 'required|exists:academic_years,id',
            'to_academic_year_id' => 'required|exists:academic_years,id',
            'class_room_ids' => 'nullable|array',
            'class_room_ids.*' => 'exists:class_rooms,id',
        ]);

        DB::beginTransaction();
        try {
            $fromYear = AcademicYear::findOrFail($validated['from_academic_year_id']);
            $toYear = AcademicYear::findOrFail($validated['to_academic_year_id']);

            // Get schedules from previous semester
            $query = Schedule::where('academic_year_id', $fromYear->id)
                ->with(['workloadAllocation']);

            // Filter by class if specified
            if (!empty($validated['class_room_ids'])) {
                $query->whereIn('class_room_id', $validated['class_room_ids']);
            }

            $schedules = $query->get();

            if ($schedules->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada jadwal yang bisa disalin dari semester sebelumnya',
                ], 422);
            }

            $copied = 0;
            $skipped = 0;
            $errors = [];

            foreach ($schedules as $schedule) {
                // Find matching allocation in new semester
                $newAllocation = TeacherWorkloadAllocation::where('academic_year_id', $toYear->id)
                    ->where('teacher_id', $schedule->workloadAllocation->teacher_id)
                    ->where('subject_id', $schedule->workloadAllocation->subject_id)
                    ->where('class_room_id', $schedule->workloadAllocation->class_room_id)
                    ->first();

                if (!$newAllocation) {
                    $errors[] = "Alokasi tidak ditemukan untuk {$schedule->workloadAllocation->subject->name} - {$schedule->workloadAllocation->classRoom->name}";
                    $skipped++;
                    continue;
                }

                // Check if schedule already exists
                $exists = Schedule::where('academic_year_id', $toYear->id)
                    ->where('class_room_id', $schedule->class_room_id)
                    ->where('time_slot_id', $schedule->time_slot_id)
                    ->where('day', $schedule->day)
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                // Copy schedule
                Schedule::create([
                    'workload_allocation_id' => $newAllocation->id,
                    'time_slot_id' => $schedule->time_slot_id,
                    'day' => $schedule->day,
                    'class_room_id' => $schedule->class_room_id,
                    'academic_year_id' => $toYear->id,
                    'ruang_kelas' => $schedule->ruang_kelas,
                    'status' => 'draft',
                ]);

                $copied++;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "$copied jadwal berhasil disalin, $skipped dilewati",
                'copied' => $copied,
                'skipped' => $skipped,
                'errors' => $errors,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyalin jadwal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all conflicts
     */
    public function getAllConflicts(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $conflicts = $this->conflictService->getAllConflicts($academicYearId);

        return response()->json([
            'conflicts' => $conflicts,
            'count' => count($conflicts),
        ]);
    }

    /**
     * Suggest time slot
     */
    public function suggestTimeSlot(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:classes,id',
            'day_of_week' => 'required|integer|min:1|max:6',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $suggested = $this->conflictService->suggestTimeSlot(
            $validated['teacher_id'],
            $validated['class_id'],
            $validated['day_of_week'],
            $validated['academic_year_id']
        );

        if ($suggested) {
            return response()->json([
                'success' => true,
                'time_slot' => $suggested,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Tidak ada slot yang tersedia',
        ], 404);
    }
}
