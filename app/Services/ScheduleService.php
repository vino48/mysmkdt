<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\ScheduleConflict;
use App\Models\ScheduleTemplate;
use App\Models\TeacherWorkload;
use App\Models\RoomAvailability;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ScheduleService
{
    /**
     * Detect conflicts untuk schedule tertentu
     */
    public function detectConflicts(Schedule $schedule): array
    {
        $conflicts = [];

        // 1. Cek bentrok guru
        $teacherConflict = Schedule::where('id', '!=', $schedule->id)
            ->where('academic_year_id', $schedule->academic_year_id)
            ->where('teacher_id', $schedule->teacher_id)
            ->where('hari', $schedule->hari)
            ->where('jam_ke', $schedule->jam_ke)
            ->where('is_active', true)
            ->first();

        if ($teacherConflict) {
            $conflicts[] = [
                'type' => 'teacher',
                'message' => 'Guru sudah mengajar di kelas lain pada waktu yang sama',
                'conflicting_schedule' => $teacherConflict,
            ];
        }

        // 2. Cek bentrok kelas
        $classConflict = Schedule::where('id', '!=', $schedule->id)
            ->where('academic_year_id', $schedule->academic_year_id)
            ->where('class_id', $schedule->class_id)
            ->where('hari', $schedule->hari)
            ->where('jam_ke', $schedule->jam_ke)
            ->where('is_active', true)
            ->first();

        if ($classConflict) {
            $conflicts[] = [
                'type' => 'class',
                'message' => 'Kelas sudah memiliki jadwal lain pada waktu yang sama',
                'conflicting_schedule' => $classConflict,
            ];
        }

        // 3. Cek bentrok ruangan (jika ada)
        if ($schedule->ruang_kelas) {
            $roomConflict = Schedule::where('id', '!=', $schedule->id)
                ->where('academic_year_id', $schedule->academic_year_id)
                ->where('ruang_kelas', $schedule->ruang_kelas)
                ->where('hari', $schedule->hari)
                ->where('jam_ke', $schedule->jam_ke)
                ->where('is_active', true)
                ->first();

            if ($roomConflict) {
                $conflicts[] = [
                    'type' => 'room',
                    'message' => 'Ruangan sudah digunakan pada waktu yang sama',
                    'conflicting_schedule' => $roomConflict,
                ];
            }
        }

        return $conflicts;
    }

    /**
     * Validate dan log conflicts
     */
    public function validateAndLogConflicts(Schedule $schedule): bool
    {
        $conflicts = $this->detectConflicts($schedule);

        if (empty($conflicts)) {
            return true;
        }

        foreach ($conflicts as $conflict) {
            ScheduleConflict::create([
                'schedule_id' => $schedule->id,
                'conflict_type' => $conflict['type'],
                'day' => $schedule->hari,
                'time_slot' => $schedule->jam_ke,
                'start_time' => $schedule->jam_mulai,
                'end_time' => $schedule->jam_selesai,
                'conflict_description' => $conflict['message'],
                'conflicting_schedules' => [$conflict['conflicting_schedule']->id],
                'status' => 'detected',
            ]);
        }

        return false;
    }

    /**
     * Get all conflicts untuk academic year
     */
    public function getAllConflicts(int $academicYearId, ?string $status = null): Collection
    {
        $query = ScheduleConflict::with(['schedule.class', 'schedule.subject', 'schedule.teacher'])
            ->whereHas('schedule', function ($q) use ($academicYearId) {
                $q->where('academic_year_id', $academicYearId);
            });

        if ($status) {
            $query->where('status', $status);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Auto generate schedule (basic algorithm)
     */
    public function autoGenerateSchedule(
        int $academicYearId,
        int $templateId,
        array $classSubjectTeacherMapping
    ): array {
        DB::beginTransaction();

        try {
            $template = ScheduleTemplate::findOrFail($templateId);
            $generated = [];
            $conflicts = [];

            foreach ($classSubjectTeacherMapping as $mapping) {
                $classId = $mapping['class_id'];
                $subjectId = $mapping['subject_id'];
                $teacherId = $mapping['teacher_id'];
                $hoursPerWeek = $mapping['hours_per_week'];
                $preferredRoom = $mapping['preferred_room'] ?? null;

                // Distribusi jam ke hari-hari
                $slotsNeeded = $hoursPerWeek;
                $dayIndex = 0;
                $slotIndex = 0;

                while ($slotsNeeded > 0 && $dayIndex < count($template->days)) {
                    $day = $template->days[$dayIndex];
                    $timeSlot = $template->time_slots[$slotIndex] ?? null;

                    if (!$timeSlot) {
                        $dayIndex++;
                        $slotIndex = 0;
                        continue;
                    }

                    $schedule = Schedule::create([
                        'academic_year_id' => $academicYearId,
                        'class_id' => $classId,
                        'subject_id' => $subjectId,
                        'teacher_id' => $teacherId,
                        'hari' => $day,
                        'jam_ke' => $timeSlot['jam_ke'],
                        'jam_mulai' => $timeSlot['jam_mulai'],
                        'jam_selesai' => $timeSlot['jam_selesai'],
                        'ruang_kelas' => $preferredRoom,
                        'is_active' => true,
                    ]);

                    // Check conflicts
                    $scheduleConflicts = $this->detectConflicts($schedule);
                    if (!empty($scheduleConflicts)) {
                        $conflicts[] = [
                            'schedule_id' => $schedule->id,
                            'conflicts' => $scheduleConflicts,
                        ];
                        // Rollback this schedule if conflict
                        $schedule->delete();
                    } else {
                        $generated[] = $schedule;
                        $slotsNeeded--;
                    }

                    $slotIndex++;
                }
            }

            // Update teacher workload
            $this->updateTeacherWorkloads($academicYearId);

            DB::commit();

            return [
                'success' => true,
                'generated_count' => count($generated),
                'conflict_count' => count($conflicts),
                'generated_schedules' => $generated,
                'conflicts' => $conflicts,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Update teacher workload berdasarkan schedule
     */
    public function updateTeacherWorkloads(int $academicYearId, string $semester = 'ganjil'): void
    {
        $teachers = Teacher::all();

        foreach ($teachers as $teacher) {
            $schedules = Schedule::where('academic_year_id', $academicYearId)
                ->where('teacher_id', $teacher->id)
                ->where('is_active', true)
                ->with('subject')
                ->get();

            $totalHours = $schedules->count();
            $totalClasses = $schedules->unique('class_id')->count();

            $subjectDistribution = $schedules->groupBy('subject_id')->map(function ($group) {
                return [
                    'subject_id' => $group->first()->subject_id,
                    'subject_name' => $group->first()->subject->name ?? '',
                    'hours' => $group->count(),
                    'classes' => $group->unique('class_id')->count(),
                ];
            })->values()->toArray();

            $workload = TeacherWorkload::updateOrCreate(
                [
                    'teacher_id' => $teacher->id,
                    'academic_year_id' => $academicYearId,
                    'semester' => $semester,
                ],
                [
                    'target_hours_per_week' => 24, // Default target
                    'actual_hours_per_week' => $totalHours,
                    'total_classes' => $totalClasses,
                    'subject_distribution' => $subjectDistribution,
                    'status' => $totalHours < 24 ? 'under' : ($totalHours > 24 ? 'over' : 'meet'),
                ]
            );
        }
    }

    /**
     * Get teacher schedule dashboard
     */
    public function getTeacherScheduleDashboard(int $teacherId, int $academicYearId): array
    {
        $schedules = Schedule::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->where('is_active', true)
            ->with(['class', 'subject'])
            ->orderBy('hari')
            ->orderBy('jam_ke')
            ->get();

        $workload = TeacherWorkload::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->first();

        $groupedByDay = $schedules->groupBy('hari')->map(function ($daySchedules) {
            return $daySchedules->sortBy('jam_ke')->values();
        });

        return [
            'schedules' => $groupedByDay,
            'workload' => $workload,
            'total_hours' => $schedules->count(),
            'total_classes' => $schedules->unique('class_id')->count(),
            'subjects' => $schedules->unique('subject_id')->pluck('subject.name', 'subject_id'),
        ];
    }

    /**
     * Get available rooms for specific time slot
     */
    public function getAvailableRooms(string $day, int $jamKe, int $academicYearId): Collection
    {
        $usedRooms = Schedule::where('academic_year_id', $academicYearId)
            ->where('hari', $day)
            ->where('jam_ke', $jamKe)
            ->where('is_active', true)
            ->whereNotNull('ruang_kelas')
            ->pluck('ruang_kelas')
            ->toArray();

        return RoomAvailability::available()
            ->whereNotIn('room_code', $usedRooms)
            ->get();
    }
}
