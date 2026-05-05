<?php

namespace App\Services;

use App\Models\{
    KpiCriteria,
    TeacherKpiScore,
    KpiMonitoringLog,
    TeachingDeviceCompleteness,
    TeachingImplementationMonitoring,
    KpiTarget,
    LearningAchievement,
    LearningObjective,
    LearningObjectiveFlow,
    TeachingModule,
    KktpSetting,
    FinalScore,
    ReportCardGeneration
};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KpiMonitoringService
{
    /**
     * Calculate teaching device completeness for a teacher
     */
    public function calculateDeviceCompleteness(int $teacherId, int $subjectId, int $academicYearId): array
    {
        $hasCP = LearningAchievement::where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('status', 'approved')
            ->exists();

        $hasTP = LearningObjective::where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('status', 'approved')
            ->exists();

        $hasATP = LearningObjectiveFlow::where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('status', 'approved')
            ->exists();

        $hasModulAjar = TeachingModule::where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('status', 'approved')
            ->exists();

        $hasKKTP = KktpSetting::where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->exists();

        $completedItems = collect([$hasCP, $hasTP, $hasATP, $hasModulAjar, $hasKKTP])
            ->filter(fn($item) => $item === true)
            ->count();

        $percentage = ($completedItems / 5) * 100;

        TeachingDeviceCompleteness::updateOrCreate(
            [
                'teacher_id' => $teacherId,
                'subject_id' => $subjectId,
                'academic_year_id' => $academicYearId,
            ],
            [
                'has_cp' => $hasCP,
                'has_tp' => $hasTP,
                'has_atp' => $hasATP,
                'has_modul_ajar' => $hasModulAjar,
                'has_kktp' => $hasKKTP,
                'completeness_percentage' => $percentage,
                'last_checked_at' => now(),
            ]
        );

        return [
            'has_cp' => $hasCP,
            'has_tp' => $hasTP,
            'has_atp' => $hasATP,
            'has_modul_ajar' => $hasModulAjar,
            'has_kktp' => $hasKKTP,
            'completeness_percentage' => $percentage,
        ];
    }

    /**
     * Calculate teaching implementation monitoring
     */
    public function calculateImplementationMonitoring(
        int $teacherId,
        int $subjectId,
        int $classId,
        int $academicYearId,
        string $semester
    ): array {
        // Total meetings from schedule
        $totalMeetings = DB::table('schedules')
            ->where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('class_id', $classId)
            ->where('academic_year_id', $academicYearId)
            ->count();

        // Completed meetings from attendance
        $completedMeetings = DB::table('attendance_teaching')
            ->where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->where('class_id', $classId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->whereNotNull('attended_at')
            ->count();

        $attendancePercentage = $totalMeetings > 0 
            ? round(($completedMeetings / $totalMeetings) * 100) 
            : 0;

        // Scoring completeness
        $totalStudents = DB::table('student_classes')
            ->where('class_id', $classId)
            ->where('academic_year_id', $academicYearId)
            ->count();

        $scoredStudents = FinalScore::where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->whereIn('student_id', function($query) use ($classId, $academicYearId) {
                $query->select('student_id')
                    ->from('student_classes')
                    ->where('class_id', $classId)
                    ->where('academic_year_id', $academicYearId);
            })
            ->whereNotNull('final_score')
            ->count();

        $scoringCompleteness = $totalStudents > 0 
            ? round(($scoredStudents / $totalStudents) * 100) 
            : 0;

        // Report card completeness
        $reportCardCount = ReportCardGeneration::where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->where('status', 'completed')
            ->whereIn('student_id', function($query) use ($classId, $academicYearId) {
                $query->select('student_id')
                    ->from('student_classes')
                    ->where('class_id', $classId)
                    ->where('academic_year_id', $academicYearId);
            })
            ->count();

        $reportCardCompleteness = $totalStudents > 0 
            ? round(($reportCardCount / $totalStudents) * 100) 
            : 0;

        TeachingImplementationMonitoring::updateOrCreate(
            [
                'teacher_id' => $teacherId,
                'subject_id' => $subjectId,
                'class_id' => $classId,
                'academic_year_id' => $academicYearId,
                'semester' => $semester,
            ],
            [
                'total_meetings' => $totalMeetings,
                'completed_meetings' => $completedMeetings,
                'attendance_percentage' => $attendancePercentage,
                'scoring_completeness' => $scoringCompleteness,
                'report_card_completeness' => $reportCardCompleteness,
                'last_updated_at' => now(),
            ]
        );

        return [
            'total_meetings' => $totalMeetings,
            'completed_meetings' => $completedMeetings,
            'attendance_percentage' => $attendancePercentage,
            'scoring_completeness' => $scoringCompleteness,
            'report_card_completeness' => $reportCardCompleteness,
        ];
    }

    /**
     * Calculate KPI score for a teacher
     */
    public function calculateKpiScore(
        int $teacherId,
        int $academicYearId,
        string $semester
    ): array {
        $criteria = KpiCriteria::active()->get();
        $scores = [];
        $totalWeightedScore = 0;
        $totalWeight = 0;

        foreach ($criteria as $criterion) {
            $score = $this->calculateCriterionScore(
                $teacherId,
                $criterion,
                $academicYearId,
                $semester
            );

            TeacherKpiScore::updateOrCreate(
                [
                    'teacher_id' => $teacherId,
                    'kpi_criteria_id' => $criterion->id,
                    'academic_year_id' => $academicYearId,
                    'semester' => $semester,
                ],
                [
                    'score' => $score,
                    'calculated_at' => now(),
                ]
            );

            $weightedScore = ($score * $criterion->weight) / 100;
            $totalWeightedScore += $weightedScore;
            $totalWeight += $criterion->weight;

            $scores[$criterion->code] = [
                'name' => $criterion->name,
                'category' => $criterion->category,
                'score' => $score,
                'weight' => $criterion->weight,
                'weighted_score' => $weightedScore,
            ];
        }

        $finalScore = $totalWeight > 0 ? round($totalWeightedScore) : 0;

        return [
            'teacher_id' => $teacherId,
            'academic_year_id' => $academicYearId,
            'semester' => $semester,
            'criteria_scores' => $scores,
            'final_score' => $finalScore,
            'calculated_at' => now()->toDateTimeString(),
        ];
    }

    /**
     * Calculate score for a specific criterion
     */
    private function calculateCriterionScore(
        int $teacherId,
        KpiCriteria $criterion,
        int $academicYearId,
        string $semester
    ): int {
        switch ($criterion->category) {
            case 'perangkat_ajar':
                return $this->calculatePerangkatAjarScore($teacherId, $academicYearId);
            
            case 'jadwal':
                return $this->calculateJadwalScore($teacherId, $academicYearId, $semester);
            
            case 'penilaian':
                return $this->calculatePenilaianScore($teacherId, $academicYearId, $semester);
            
            case 'rapor':
                return $this->calculateRaporScore($teacherId, $academicYearId, $semester);
            
            case 'kehadiran':
                return $this->calculateKehadiranScore($teacherId, $academicYearId, $semester);
            
            default:
                return 0;
        }
    }

    private function calculatePerangkatAjarScore(int $teacherId, int $academicYearId): int
    {
        $completeness = TeachingDeviceCompleteness::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->avg('completeness_percentage');

        return round($completeness ?? 0);
    }

    private function calculateJadwalScore(int $teacherId, int $academicYearId, string $semester): int
    {
        $hasSchedule = DB::table('schedules')
            ->where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->exists();

        $conflicts = DB::table('schedule_conflicts')
            ->where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->where('is_resolved', false)
            ->count();

        if (!$hasSchedule) return 0;
        if ($conflicts === 0) return 100;
        if ($conflicts <= 2) return 80;
        if ($conflicts <= 5) return 60;
        return 40;
    }

    private function calculatePenilaianScore(int $teacherId, int $academicYearId, string $semester): int
    {
        $monitoring = TeachingImplementationMonitoring::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->avg('scoring_completeness');

        return round($monitoring ?? 0);
    }

    private function calculateRaporScore(int $teacherId, int $academicYearId, string $semester): int
    {
        $monitoring = TeachingImplementationMonitoring::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->avg('report_card_completeness');

        return round($monitoring ?? 0);
    }

    private function calculateKehadiranScore(int $teacherId, int $academicYearId, string $semester): int
    {
        $monitoring = TeachingImplementationMonitoring::where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->avg('attendance_percentage');

        return round($monitoring ?? 0);
    }

    /**
     * Get KPI dashboard for Waka Kurikulum
     */
    public function getKpiDashboard(int $academicYearId, string $semester): array
    {
        $teachers = DB::table('users')
            ->where('role', 'teacher')
            ->get();

        $dashboard = [];

        foreach ($teachers as $teacher) {
            $kpiData = $this->calculateKpiScore($teacher->id, $academicYearId, $semester);
            
            $dashboard[] = [
                'teacher_id' => $teacher->id,
                'teacher_name' => $teacher->name,
                'final_score' => $kpiData['final_score'],
                'criteria_scores' => $kpiData['criteria_scores'],
                'status' => $this->getKpiStatus($kpiData['final_score']),
            ];
        }

        usort($dashboard, fn($a, $b) => $b['final_score'] <=> $a['final_score']);

        return $dashboard;
    }

    private function getKpiStatus(int $score): string
    {
        if ($score >= 90) return 'excellent';
        if ($score >= 80) return 'good';
        if ($score >= 70) return 'satisfactory';
        if ($score >= 60) return 'needs_improvement';
        return 'poor';
    }

    /**
     * Log KPI monitoring action
     */
    public function logAction(
        int $teacherId,
        int $academicYearId,
        string $semester,
        string $category,
        string $action,
        ?string $details = null,
        int $scoreImpact = 0
    ): void {
        KpiMonitoringLog::create([
            'teacher_id' => $teacherId,
            'academic_year_id' => $academicYearId,
            'semester' => $semester,
            'category' => $category,
            'action' => $action,
            'details' => $details,
            'score_impact' => $scoreImpact,
            'logged_at' => now(),
        ]);
    }
}
