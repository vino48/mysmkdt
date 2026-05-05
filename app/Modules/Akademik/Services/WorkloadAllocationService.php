<?php

namespace App\Modules\Akademik\Services;

use App\Models\SchoolSetting;
use App\Models\TeacherWorkloadAllocation;
use App\Models\TeacherWorkloadSummary;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class WorkloadAllocationService
{
    /**
     * Calculate and update teacher workload summary
     */
    public function calculateTeacherWorkload(int $teacherId, int $academicYearId): TeacherWorkloadSummary
    {
        $allocations = TeacherWorkloadAllocation::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['approved', 'active'])
            ->get();

        $regularHours = $allocations->where('allocation_type', 'regular')->sum('allocated_hours');
        $p5Hours = $allocations->where('allocation_type', 'p5')->sum('allocated_hours');
        $pklHours = $allocations->where('allocation_type', 'pkl_supervision')->sum('allocated_hours');
        $extraHours = $allocations->where('allocation_type', 'extracurricular')->sum('allocated_hours');
        $grandTotal = $regularHours + $p5Hours + $pklHours + $extraHours;

        // Get school settings
        $settings = SchoolSetting::where('academic_year_id', $academicYearId)
            ->where('is_active', true)
            ->first();

        $minHours = $settings->min_teacher_hours ?? 18;
        $maxHours = $settings->max_teacher_hours ?? 30;

        // Determine status
        $status = 'normal';
        if ($grandTotal < $minHours) {
            $status = 'under_load';
        } elseif ($grandTotal > $maxHours) {
            $status = 'over_load';
        }

        // Update or create summary
        return TeacherWorkloadSummary::updateOrCreate(
            [
                'teacher_id' => $teacherId,
                'academic_year_id' => $academicYearId,
            ],
            [
                'total_regular_hours' => $regularHours,
                'total_p5_hours' => $p5Hours,
                'total_pkl_hours' => $pklHours,
                'total_extra_hours' => $extraHours,
                'grand_total_hours' => $grandTotal,
                'status' => $status,
                'last_calculated_at' => now(),
            ]
        );
    }

    /**
     * Alias for calculateTeacherWorkload
     */
    public function recalculateSummary(int $teacherId, int $academicYearId): TeacherWorkloadSummary
    {
        return $this->calculateTeacherWorkload($teacherId, $academicYearId);
    }

    /**
     * Recalculate all teachers workload for an academic year
     */
    public function recalculateAllWorkloads(int $academicYearId): int
    {
        $teacherIds = TeacherWorkloadAllocation::where('academic_year_id', $academicYearId)
            ->whereIn('status', ['approved', 'active'])
            ->distinct()
            ->pluck('teacher_id');

        $count = 0;
        foreach ($teacherIds as $teacherId) {
            $this->calculateTeacherWorkload($teacherId, $academicYearId);
            $count++;
        }

        return $count;
    }

    /**
     * Get workload distribution statistics
     */
    public function getWorkloadStatistics(int $academicYearId): array
    {
        $summaries = TeacherWorkloadSummary::where('academic_year_id', $academicYearId)->get();

        return [
            'total_teachers' => $summaries->count(),
            'under_load' => $summaries->where('status', 'under_load')->count(),
            'normal' => $summaries->where('status', 'normal')->count(),
            'over_load' => $summaries->where('status', 'over_load')->count(),
            'average_hours' => round($summaries->avg('grand_total_hours'), 2),
            'total_hours' => $summaries->sum('grand_total_hours'),
            'min_hours' => $summaries->min('grand_total_hours'),
            'max_hours' => $summaries->max('grand_total_hours'),
        ];
    }

    /**
     * Check if allocation will cause conflict
     */
    public function checkAllocationConflict(array $data): array
    {
        $conflicts = [];

        // Check if teacher already has allocation for same subject and class
        $existing = TeacherWorkloadAllocation::where('teacher_id', $data['teacher_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('class_room_id', $data['class_room_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->whereIn('status', ['approved', 'active'])
            ->when(isset($data['id']), function ($q) use ($data) {
                $q->where('id', '!=', $data['id']);
            })
            ->first();

        if ($existing) {
            $conflicts[] = [
                'type' => 'duplicate',
                'message' => 'Guru sudah memiliki alokasi untuk mata pelajaran dan kelas yang sama',
                'severity' => 'error',
            ];
        }

        // Check if total hours will exceed maximum
        $currentTotal = TeacherWorkloadAllocation::where('teacher_id', $data['teacher_id'])
            ->where('academic_year_id', $data['academic_year_id'])
            ->whereIn('status', ['approved', 'active'])
            ->when(isset($data['id']), function ($q) use ($data) {
                $q->where('id', '!=', $data['id']);
            })
            ->sum('allocated_hours');

        $newTotal = $currentTotal + ($data['allocated_hours'] ?? 0);

        $settings = SchoolSetting::where('academic_year_id', $data['academic_year_id'])
            ->where('is_active', true)
            ->first();

        $maxHours = $settings->max_teacher_hours ?? 30;
        $minHours = $settings->min_teacher_hours ?? 18;

        if ($newTotal > $maxHours) {
            $conflicts[] = [
                'type' => 'over_load',
                'message' => "Total jam mengajar akan melebihi batas maksimal ({$maxHours} jam). Total: {$newTotal} jam",
                'severity' => 'warning',
            ];
        }

        if ($newTotal < $minHours) {
            $conflicts[] = [
                'type' => 'under_load',
                'message' => "Total jam mengajar masih kurang dari minimal ({$minHours} jam). Total: {$newTotal} jam",
                'severity' => 'info',
            ];
        }

        return $conflicts;
    }

    /**
     * Bulk create allocations
     */
    public function bulkCreateAllocations(array $allocations, int $createdBy): array
    {
        $created = [];
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($allocations as $index => $data) {
                $data['created_by'] = $createdBy;
                $data['status'] = 'draft';

                // Check conflicts
                $conflicts = $this->checkAllocationConflict($data);
                $hasError = collect($conflicts)->where('severity', 'error')->isNotEmpty();

                if ($hasError) {
                    $errors[] = [
                        'index' => $index,
                        'data' => $data,
                        'conflicts' => $conflicts,
                    ];
                    continue;
                }

                $allocation = TeacherWorkloadAllocation::create($data);
                $created[] = $allocation;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return [
            'created' => $created,
            'errors' => $errors,
        ];
    }

    /**
     * Copy allocations from previous academic year
     */
    public function copyFromPreviousYear(int $fromAcademicYearId, int $toAcademicYearId, int $createdBy): int
    {
        $allocations = TeacherWorkloadAllocation::where('academic_year_id', $fromAcademicYearId)
            ->where('status', 'active')
            ->get();

        $count = 0;
        DB::beginTransaction();
        try {
            foreach ($allocations as $allocation) {
                // Check if teacher and class still exist
                $teacherExists = User::find($allocation->teacher_id);
                $classExists = \App\Models\ClassRoom::find($allocation->class_room_id);

                if (!$teacherExists || !$classExists) {
                    continue;
                }

                TeacherWorkloadAllocation::create([
                    'academic_year_id' => $toAcademicYearId,
                    'teacher_id' => $allocation->teacher_id,
                    'subject_id' => $allocation->subject_id,
                    'class_room_id' => $allocation->class_room_id,
                    'allocated_hours' => $allocation->allocated_hours,
                    'allocation_type' => $allocation->allocation_type,
                    'status' => 'draft',
                    'notes' => 'Disalin dari tahun ajaran sebelumnya',
                    'created_by' => $createdBy,
                ]);

                $count++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return $count;
    }

    /**
     * Get teacher workload details
     */
    public function getTeacherWorkloadDetails(int $teacherId, int $academicYearId): array
    {
        $allocations = TeacherWorkloadAllocation::with(['subject', 'classRoom'])
            ->where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->whereIn('status', ['approved', 'active'])
            ->get();

        $summary = TeacherWorkloadSummary::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->first();

        return [
            'allocations' => $allocations,
            'summary' => $summary,
            'grouped_by_type' => $allocations->groupBy('allocation_type'),
            'grouped_by_class' => $allocations->groupBy('class_room_id'),
        ];
    }
}
