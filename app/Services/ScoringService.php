<?php

namespace App\Services;

use App\Models\DailyScore;
use App\Models\QuizScore;
use App\Models\ExamScore;
use App\Models\FinalScore;
use App\Models\KktpSetting;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ScoringService
{
    /**
     * Calculate final score untuk satu siswa per mata pelajaran
     */
    public function calculateFinalScore(
        int $studentId,
        int $subjectId,
        int $academicYearId,
        string $semester
    ): ?FinalScore {
        $student = Student::findOrFail($studentId);
        
        // Get KKTP Setting
        $kktpSetting = KktpSetting::where('subject_id', $subjectId)
            ->where('grade_level', $this->getGradeLevel($student->class_id))
            ->where('semester', $semester)
            ->where('academic_year_id', $academicYearId)
            ->first();

        if (!$kktpSetting) {
            return null;
        }

        // Get Daily Scores (NH)
        $dailyScores = DailyScore::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->pluck('score');

        $avgDaily = $dailyScores->count() >= $kktpSetting->min_daily_scores
            ? round($dailyScores->avg(), 2)
            : null;

        // Get Quiz Scores (NUH)
        $quizScores = QuizScore::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->pluck('score');

        $avgQuiz = $quizScores->count() >= $kktpSetting->min_quiz_scores
            ? round($quizScores->avg(), 2)
            : null;

        // Get Exam Scores (UTS & UAS) - Readonly dari CBT
        $midtermScore = ExamScore::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->where('exam_type', 'uts')
            ->value('score');

        $finalExamScore = ExamScore::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->where('exam_type', 'uas')
            ->value('score');

        // Calculate Final Score
        if ($avgDaily && $avgQuiz && $midtermScore && $finalExamScore) {
            $finalScore = $kktpSetting->calculateFinalScore(
                $avgDaily,
                $avgQuiz,
                $midtermScore,
                $finalExamScore
            );

            $predicate = $kktpSetting->getGradePredicat($finalScore);
            $description = $kktpSetting->getGradeDescription($predicate);

            $finalScoreRecord = FinalScore::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'subject_id' => $subjectId,
                    'academic_year_id' => $academicYearId,
                    'semester' => $semester,
                ],
                [
                    'class_id' => $student->class_id,
                    'kktp_setting_id' => $kktpSetting->id,
                    'avg_daily_score' => $avgDaily,
                    'avg_quiz_score' => $avgQuiz,
                    'midterm_score' => $midtermScore,
                    'final_exam_score' => $finalExamScore,
                    'final_score' => $finalScore,
                    'predicate' => $predicate,
                    'description' => $description,
                    'needs_remedial' => $kktpSetting->needsRemedial($finalScore),
                    'needs_enrichment' => $kktpSetting->needsEnrichment($finalScore),
                ]
            );

            return $finalScoreRecord;
        }

        return null;
    }

    /**
     * Calculate final scores untuk semua siswa di kelas tertentu
     */
    public function calculateClassFinalScores(
        int $classId,
        int $subjectId,
        int $academicYearId,
        string $semester
    ): array {
        $students = Student::where('class_id', $classId)->get();
        $results = [];

        foreach ($students as $student) {
            $finalScore = $this->calculateFinalScore(
                $student->id,
                $subjectId,
                $academicYearId,
                $semester
            );

            $results[] = [
                'student_id' => $student->id,
                'student_name' => $student->name,
                'final_score' => $finalScore,
            ];
        }

        return $results;
    }

    /**
     * Sync exam scores dari API CBT
     */
    public function syncExamScoresFromCBT(
        int $academicYearId,
        string $semester,
        string $examType
    ): array {
        try {
            // Contoh integrasi API CBT
            // Sesuaikan dengan endpoint API CBT yang sebenarnya
            $response = Http::get(config('services.cbt.url') . '/api/exam-results', [
                'academic_year_id' => $academicYearId,
                'semester' => $semester,
                'exam_type' => $examType,
                'api_key' => config('services.cbt.api_key'),
            ]);

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengambil data dari API CBT',
                ];
            }

            $cbtResults = $response->json('data', []);
            $synced = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($cbtResults as $result) {
                try {
                    ExamScore::updateOrCreate(
                        [
                            'student_id' => $result['student_id'],
                            'subject_id' => $result['subject_id'],
                            'academic_year_id' => $academicYearId,
                            'semester' => $semester,
                            'exam_type' => $examType,
                        ],
                        [
                            'class_id' => $result['class_id'],
                            'score' => $result['score'],
                            'cbt_exam_id' => $result['exam_id'] ?? null,
                            'exam_date' => $result['exam_date'] ?? now(),
                            'cbt_metadata' => $result['metadata'] ?? null,
                            'synced_at' => now(),
                            'synced_by' => auth()->id(),
                            'is_locked' => true, // Readonly
                        ]
                    );

                    $synced++;

                    // Auto calculate final score setelah sync
                    $this->calculateFinalScore(
                        $result['student_id'],
                        $result['subject_id'],
                        $academicYearId,
                        $semester
                    );
                } catch (\Exception $e) {
                    $errors[] = [
                        'student_id' => $result['student_id'],
                        'error' => $e->getMessage(),
                    ];
                }
            }

            DB::commit();

            return [
                'success' => true,
                'synced_count' => $synced,
                'errors' => $errors,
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
     * Get grade level dari class_id
     */
    private function getGradeLevel(int $classId): string
    {
        $class = \App\Models\ClassRoom::find($classId);
        
        if (!$class) {
            return 'X';
        }

        // Asumsi nama kelas format: "X TKJ 1", "XI RPL 2", dll
        $className = $class->name;
        
        if (str_contains($className, 'XII')) {
            return 'XII';
        } elseif (str_contains($className, 'XI')) {
            return 'XI';
        } else {
            return 'X';
        }
    }

    /**
     * Get monitoring input nilai guru
     */
    public function getTeacherScoreMonitoring(
        int $teacherId,
        int $academicYearId,
        string $semester
    ): array {
        $subjects = DB::table('schedules')
            ->where('teacher_id', $teacherId)
            ->where('academic_year_id', $academicYearId)
            ->distinct()
            ->pluck('subject_id');

        $monitoring = [];

        foreach ($subjects as $subjectId) {
            $classes = DB::table('schedules')
                ->where('teacher_id', $teacherId)
                ->where('subject_id', $subjectId)
                ->where('academic_year_id', $academicYearId)
                ->distinct()
                ->pluck('class_id');

            foreach ($classes as $classId) {
                $students = Student::where('class_id', $classId)->get();
                $totalStudents = $students->count();

                $dailyScoreCount = DailyScore::where('teacher_id', $teacherId)
                    ->where('subject_id', $subjectId)
                    ->where('class_id', $classId)
                    ->where('academic_year_id', $academicYearId)
                    ->where('semester', $semester)
                    ->distinct('student_id')
                    ->count('student_id');

                $quizScoreCount = QuizScore::where('teacher_id', $teacherId)
                    ->where('subject_id', $subjectId)
                    ->where('class_id', $classId)
                    ->where('academic_year_id', $academicYearId)
                    ->where('semester', $semester)
                    ->distinct('student_id')
                    ->count('student_id');

                $finalScoreCount = FinalScore::where('subject_id', $subjectId)
                    ->where('class_id', $classId)
                    ->where('academic_year_id', $academicYearId)
                    ->where('semester', $semester)
                    ->whereNotNull('final_score')
                    ->count();

                $monitoring[] = [
                    'subject_id' => $subjectId,
                    'class_id' => $classId,
                    'total_students' => $totalStudents,
                    'daily_score_progress' => $totalStudents > 0 ? round(($dailyScoreCount / $totalStudents) * 100, 2) : 0,
                    'quiz_score_progress' => $totalStudents > 0 ? round(($quizScoreCount / $totalStudents) * 100, 2) : 0,
                    'final_score_progress' => $totalStudents > 0 ? round(($finalScoreCount / $totalStudents) * 100, 2) : 0,
                ];
            }
        }

        return $monitoring;
    }
}
