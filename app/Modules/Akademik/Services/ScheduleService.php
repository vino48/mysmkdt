<?php

namespace App\Modules\Akademik\Services;

use App\Models\Schedule;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ScheduleService
{
    /**
     * Get filtered schedules with pagination
     */
    public function getFilteredSchedules($filters = [])
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        
        $query = Schedule::with(['classRoom', 'subject', 'teacher'])
            ->where('academic_year_id', $academicYear->id ?? null);

        if (!empty($filters['class_id'])) {
            $query->where('class_id', $filters['class_id']);
        }

        if (!empty($filters['day'])) {
            $query->where('day', $filters['day']);
        }

        if (!empty($filters['teacher_id'])) {
            $query->where('teacher_id', $filters['teacher_id']);
        }

        return $query->orderBy('day')
            ->orderBy('start_time')
            ->paginate(20);
    }

    /**
     * Get master data for schedule form
     */
    public function getMasterData()
    {
        return [
            'classes' => ClassRoom::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => User::role('guru_mapel')->orderBy('name')->get(),
            'days' => [
                'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'
            ],
            'academicYear' => AcademicYear::where('is_active', true)->first()
        ];
    }

    /**
     * Create new schedule
     */
    public function createSchedule(array $data)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        
        if (!$academicYear) {
            throw new \Exception('Tidak ada tahun ajaran aktif');
        }

        // Check for time conflicts
        $conflict = $this->checkTimeConflict(
            $data['class_id'],
            $data['day'],
            $data['start_time'],
            $data['end_time']
        );

        if ($conflict) {
            throw new \Exception('Jadwal bentrok dengan jadwal lain di kelas yang sama');
        }

        return Schedule::create([
            'academic_year_id' => $academicYear->id,
            'class_id' => $data['class_id'],
            'subject_id' => $data['subject_id'],
            'teacher_id' => $data['teacher_id'],
            'day' => $data['day'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'room' => $data['room'] ?? null,
        ]);
    }

    /**
     * Update existing schedule
     */
    public function updateSchedule(Schedule $schedule, array $data)
    {
        // Check for time conflicts (excluding current schedule)
        $conflict = $this->checkTimeConflict(
            $data['class_id'],
            $data['day'],
            $data['start_time'],
            $data['end_time'],
            $schedule->id
        );

        if ($conflict) {
            throw new \Exception('Jadwal bentrok dengan jadwal lain di kelas yang sama');
        }

        $schedule->update([
            'class_id' => $data['class_id'],
            'subject_id' => $data['subject_id'],
            'teacher_id' => $data['teacher_id'],
            'day' => $data['day'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'room' => $data['room'] ?? null,
        ]);

        return $schedule;
    }

    /**
     * Delete schedule
     */
    public function deleteSchedule(Schedule $schedule)
    {
        return $schedule->delete();
    }

    /**
     * Check for time conflicts
     */
    private function checkTimeConflict($classId, $day, $startTime, $endTime, $excludeId = null)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        
        $query = Schedule::where('academic_year_id', $academicYear->id ?? null)
            ->where('class_id', $classId)
            ->where('day', $day)
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q2) use ($startTime, $endTime) {
                        $q2->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Get teacher's schedule
     */
    public function getTeacherSchedule($teacherId)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        
        return Schedule::with(['classRoom', 'subject'])
            ->where('academic_year_id', $academicYear->id ?? null)
            ->where('teacher_id', $teacherId)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day');
    }

    /**
     * Get class schedule
     */
    public function getClassSchedule($classId)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        
        return Schedule::with(['subject', 'teacher'])
            ->where('academic_year_id', $academicYear->id ?? null)
            ->where('class_id', $classId)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day');
    }
}
