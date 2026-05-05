<?php

namespace App\Modules\Akademik\Services;

use App\Models\StudentScore;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentScoreService
{
    /**
     * Get filtered scores with pagination
     */
    public function getFilteredScores($filters = [])
    {
        $query = StudentScore::with(['student', 'subject', 'academicYear']);

        // Filter by academic year
        if (!empty($filters['academic_year_id'])) {
            $query->where('academic_year_id', $filters['academic_year_id']);
        } else {
            $academicYear = AcademicYear::where('is_active', true)->first();
            if ($academicYear) {
                $query->where('academic_year_id', $academicYear->id);
            }
        }

        // Filter by class
        if (!empty($filters['class_id'])) {
            $query->whereHas('student', function ($q) use ($filters) {
                $q->where('class_id', $filters['class_id']);
            });
        }

        // Filter by subject
        if (!empty($filters['subject_id'])) {
            $query->where('subject_id', $filters['subject_id']);
        }

        // Filter by semester
        if (!empty($filters['semester'])) {
            $query->where('semester', $filters['semester']);
        }

        // Filter by score type
        if (!empty($filters['score_type'])) {
            $query->where('score_type', $filters['score_type']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate(50);
    }

    /**
     * Get master data for score form
     */
    public function getMasterData()
    {
        return [
            'classes' => ClassRoom::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'academicYears' => AcademicYear::orderBy('year', 'desc')->get(),
            'scoreTypes' => [
                'tugas' => 'Tugas',
                'uh' => 'Ulangan Harian',
                'pts' => 'PTS',
                'pas' => 'PAS',
                'praktik' => 'Praktik',
                'proyek' => 'Proyek',
            ],
            'semesters' => [1, 2],
        ];
    }

    /**
     * Get students by class for score input
     */
    public function getStudentsByClass($classId)
    {
        return Student::where('class_id', $classId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    /**
     * Create new score (single or bulk)
     */
    public function createScore(array $data)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        
        if (!$academicYear) {
            throw new \Exception('Tidak ada tahun ajaran aktif');
        }

        // Single score
        if (isset($data['student_id'])) {
            return $this->createSingleScore($data, $academicYear);
        }

        // Bulk scores
        if (isset($data['scores']) && is_array($data['scores'])) {
            return $this->createBulkScores($data, $academicYear);
        }

        throw new \Exception('Data nilai tidak valid');
    }

    /**
     * Create single score
     */
    private function createSingleScore(array $data, $academicYear)
    {
        // Check if score already exists
        $exists = StudentScore::where('student_id', $data['student_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('academic_year_id', $academicYear->id)
            ->where('semester', $data['semester'])
            ->where('score_type', $data['score_type'])
            ->exists();

        if ($exists) {
            throw new \Exception('Nilai untuk siswa ini sudah ada');
        }

        return StudentScore::create([
            'student_id' => $data['student_id'],
            'subject_id' => $data['subject_id'],
            'academic_year_id' => $academicYear->id,
            'semester' => $data['semester'],
            'score_type' => $data['score_type'],
            'score' => $data['score'],
            'description' => $data['description'] ?? null,
            'created_by' => Auth::id(),
        ]);
    }

    /**
     * Create bulk scores
     */
    private function createBulkScores(array $data, $academicYear)
    {
        DB::beginTransaction();
        try {
            $created = 0;
            $skipped = 0;

            foreach ($data['scores'] as $scoreData) {
                // Check if score already exists
                $exists = StudentScore::where('student_id', $scoreData['student_id'])
                    ->where('subject_id', $data['subject_id'])
                    ->where('academic_year_id', $academicYear->id)
                    ->where('semester', $data['semester'])
                    ->where('score_type', $data['score_type'])
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                StudentScore::create([
                    'student_id' => $scoreData['student_id'],
                    'subject_id' => $data['subject_id'],
                    'academic_year_id' => $academicYear->id,
                    'semester' => $data['semester'],
                    'score_type' => $data['score_type'],
                    'score' => $scoreData['score'],
                    'description' => $data['description'] ?? null,
                    'created_by' => Auth::id(),
                ]);

                $created++;
            }

            DB::commit();

            return [
                'created' => $created,
                'skipped' => $skipped,
                'total' => count($data['scores']),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update existing score
     */
    public function updateScore(StudentScore $score, array $data)
    {
        $score->update([
            'score' => $data['score'],
            'description' => $data['description'] ?? null,
        ]);

        return $score;
    }

    /**
     * Delete score
     */
    public function deleteScore(StudentScore $score)
    {
        return $score->delete();
    }

    /**
     * Get student's scores summary
     */
    public function getStudentScoresSummary($studentId, $academicYearId = null, $semester = null)
    {
        $query = StudentScore::with('subject')
            ->where('student_id', $studentId);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        } else {
            $academicYear = AcademicYear::where('is_active', true)->first();
            if ($academicYear) {
                $query->where('academic_year_id', $academicYear->id);
            }
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        return $query->get()->groupBy('subject_id');
    }

    /**
     * Calculate average score by type
     */
    public function calculateAverageByType($studentId, $subjectId, $academicYearId, $semester)
    {
        $scores = StudentScore::where('student_id', $studentId)
            ->where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->get()
            ->groupBy('score_type');

        $averages = [];
        foreach ($scores as $type => $typeScores) {
            $averages[$type] = $typeScores->avg('score');
        }

        return $averages;
    }

    /**
     * Get class scores for a subject
     */
    public function getClassScores($classId, $subjectId, $academicYearId = null, $semester = null)
    {
        $academicYearId = $academicYearId ?? AcademicYear::where('is_active', true)->first()?->id;

        $students = Student::where('class_id', $classId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $scores = StudentScore::where('subject_id', $subjectId)
            ->where('academic_year_id', $academicYearId)
            ->when($semester, function ($q) use ($semester) {
                $q->where('semester', $semester);
            })
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->groupBy('student_id');

        return [
            'students' => $students,
            'scores' => $scores,
        ];
    }
}
