<?php

namespace App\Modules\Akademik\Services;

use App\Models\TeachingJournal;
use App\Models\Schedule;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TeachingJournalService
{
    /**
     * Get filtered journals with pagination
     */
    public function getFilteredJournals($filters = [])
    {
        $query = TeachingJournal::with(['schedule.classRoom', 'schedule.subject', 'teacher']);

        // Filter by teacher (for non-admin users)
        $user = Auth::user();
        $userRoles = $user->roles->pluck('name')->toArray();
        $isAdmin = in_array('super_admin', $userRoles) || in_array('waka_kurikulum', $userRoles) || in_array('kepala_sekolah', $userRoles);
        
        if (!$isAdmin) {
            $query->where('teacher_id', Auth::id());
        } elseif (!empty($filters['teacher_id'])) {
            $query->where('teacher_id', $filters['teacher_id']);
        }

        // Filter by date
        if (!empty($filters['date'])) {
            $query->whereDate('date', $filters['date']);
        } else {
            // Default: current month
            $query->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year);
        }

        // Filter by class
        if (!empty($filters['class_id'])) {
            $query->whereHas('schedule', function ($q) use ($filters) {
                $q->where('class_id', $filters['class_id']);
            });
        }

        return $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    }

    /**
     * Get teacher's schedules for journal creation
     */
    public function getTeacherSchedules($teacherId = null)
    {
        $teacherId = $teacherId ?? Auth::id();
        $academicYear = AcademicYear::where('is_active', true)->first();

        return Schedule::with(['classRoom', 'subject'])
            ->where('academic_year_id', $academicYear->id ?? null)
            ->where('teacher_id', $teacherId)
            ->orderBy('day')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Create new journal entry
     */
    public function createJournal(array $data)
    {
        $schedule = Schedule::findOrFail($data['schedule_id']);

        // Check if journal already exists for this schedule and date
        $exists = TeachingJournal::where('schedule_id', $data['schedule_id'])
            ->whereDate('date', $data['date'])
            ->exists();

        if ($exists) {
            throw new \Exception('Jurnal untuk jadwal ini pada tanggal tersebut sudah ada');
        }

        return TeachingJournal::create([
            'schedule_id' => $data['schedule_id'],
            'teacher_id' => $schedule->teacher_id,
            'date' => $data['date'],
            'topic' => $data['topic'],
            'description' => $data['description'] ?? null,
            'students_present' => $data['students_present'] ?? 0,
            'students_absent' => $data['students_absent'] ?? 0,
            'students_sick' => $data['students_sick'] ?? 0,
            'students_permission' => $data['students_permission'] ?? 0,
            'notes' => $data['notes'] ?? null,
        ]);
    }

    /**
     * Update existing journal
     */
    public function updateJournal(TeachingJournal $journal, array $data)
    {
        // Check if user owns this journal
        $user = Auth::user();
        $userRoles = $user->roles->pluck('name')->toArray();
        $canEdit = in_array('super_admin', $userRoles) || in_array('waka_kurikulum', $userRoles);
        
        if (!$canEdit && $journal->teacher_id !== Auth::id()) {
            throw new \Exception('Anda tidak memiliki akses untuk mengubah jurnal ini');
        }

        $journal->update([
            'topic' => $data['topic'],
            'description' => $data['description'] ?? null,
            'students_present' => $data['students_present'] ?? 0,
            'students_absent' => $data['students_absent'] ?? 0,
            'students_sick' => $data['students_sick'] ?? 0,
            'students_permission' => $data['students_permission'] ?? 0,
            'notes' => $data['notes'] ?? null,
        ]);

        return $journal;
    }

    /**
     * Delete journal
     */
    public function deleteJournal(TeachingJournal $journal)
    {
        // Check if user owns this journal
        $user = Auth::user();
        $userRoles = $user->roles->pluck('name')->toArray();
        $canDelete = in_array('super_admin', $userRoles) || in_array('waka_kurikulum', $userRoles);
        
        if (!$canDelete && $journal->teacher_id !== Auth::id()) {
            throw new \Exception('Anda tidak memiliki akses untuk menghapus jurnal ini');
        }

        return $journal->delete();
    }

    /**
     * Get journal statistics for a teacher
     */
    public function getTeacherStats($teacherId, $month = null, $year = null)
    {
        $month = $month ?? Carbon::now()->month;
        $year = $year ?? Carbon::now()->year;

        $totalSchedules = Schedule::where('teacher_id', $teacherId)
            ->whereHas('academicYear', function ($q) {
                $q->where('is_active', true);
            })
            ->count();

        $totalJournals = TeachingJournal::where('teacher_id', $teacherId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->count();

        $expectedJournals = $this->calculateExpectedJournals($teacherId, $month, $year);

        return [
            'total_schedules' => $totalSchedules,
            'total_journals' => $totalJournals,
            'expected_journals' => $expectedJournals,
            'completion_rate' => $expectedJournals > 0 ? round(($totalJournals / $expectedJournals) * 100, 2) : 0,
        ];
    }

    /**
     * Calculate expected journals for a teacher in a month
     */
    private function calculateExpectedJournals($teacherId, $month, $year)
    {
        $schedules = Schedule::where('teacher_id', $teacherId)
            ->whereHas('academicYear', function ($q) {
                $q->where('is_active', true);
            })
            ->get();

        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $expectedCount = 0;

        foreach ($schedules as $schedule) {
            // Count how many times this day occurs in the month
            $dayName = $schedule->day;
            $dayMapping = [
                'Senin' => Carbon::MONDAY,
                'Selasa' => Carbon::TUESDAY,
                'Rabu' => Carbon::WEDNESDAY,
                'Kamis' => Carbon::THURSDAY,
                'Jumat' => Carbon::FRIDAY,
                'Sabtu' => Carbon::SATURDAY,
            ];

            if (isset($dayMapping[$dayName])) {
                $dayOfWeek = $dayMapping[$dayName];
                $count = 0;

                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $date = Carbon::create($year, $month, $day);
                    if ($date->dayOfWeek === $dayOfWeek) {
                        $count++;
                    }
                }

                $expectedCount += $count;
            }
        }

        return $expectedCount;
    }
}
