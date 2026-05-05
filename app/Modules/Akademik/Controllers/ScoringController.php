<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DailyScore;
use App\Models\QuizScore;
use App\Models\ExamScore;
use App\Models\FinalScore;
use App\Services\ScoringService;
use Illuminate\Http\Request;

class ScoringController extends Controller
{
    protected $scoringService;

    public function __construct(ScoringService $scoringService)
    {
        $this->scoringService = $scoringService;
    }

    // ============================================
    // DAILY SCORES (NH)
    // ============================================

    public function getDailyScores(Request $request)
    {
        $query = DailyScore::with(['student', 'subject', 'teacher', 'class']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        return response()->json($query->orderBy('score_date', 'desc')->paginate(50));
    }

    public function storeDailyScore(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'score_number' => 'required|integer|min:1',
            'score' => 'required|numeric|min:0|max:100',
            'score_date' => 'required|date',
            'description' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $dailyScore = DailyScore::create($validated);

        // Auto calculate final score
        $this->scoringService->calculateFinalScore(
            $validated['student_id'],
            $validated['subject_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        return response()->json([
            'message' => 'Nilai harian berhasil disimpan',
            'data' => $dailyScore
        ], 201);
    }

    public function bulkStoreDailyScores(Request $request)
    {
        $validated = $request->validate([
            'scores' => 'required|array',
            'scores.*.student_id' => 'required|exists:students,id',
            'scores.*.score' => 'required|numeric|min:0|max:100',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'score_number' => 'required|integer|min:1',
            'score_date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $created = [];

        foreach ($validated['scores'] as $scoreData) {
            $dailyScore = DailyScore::create([
                'student_id' => $scoreData['student_id'],
                'subject_id' => $validated['subject_id'],
                'teacher_id' => $validated['teacher_id'],
                'class_id' => $validated['class_id'],
                'academic_year_id' => $validated['academic_year_id'],
                'semester' => $validated['semester'],
                'score_number' => $validated['score_number'],
                'score' => $scoreData['score'],
                'score_date' => $validated['score_date'],
                'description' => $validated['description'] ?? null,
            ]);

            $created[] = $dailyScore;

            // Auto calculate
            $this->scoringService->calculateFinalScore(
                $scoreData['student_id'],
                $validated['subject_id'],
                $validated['academic_year_id'],
                $validated['semester']
            );
        }

        return response()->json([
            'message' => count($created) . ' nilai harian berhasil disimpan',
            'data' => $created
        ], 201);
    }

    // ============================================
    // QUIZ SCORES (NUH)
    // ============================================

    public function getQuizScores(Request $request)
    {
        $query = QuizScore::with(['student', 'subject', 'teacher', 'class']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        return response()->json($query->orderBy('quiz_date', 'desc')->paginate(50));
    }

    public function storeQuizScore(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'quiz_number' => 'required|integer|min:1',
            'score' => 'required|numeric|min:0|max:100',
            'quiz_date' => 'required|date',
            'topic' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $quizScore = QuizScore::create($validated);

        // Auto calculate final score
        $this->scoringService->calculateFinalScore(
            $validated['student_id'],
            $validated['subject_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        return response()->json([
            'message' => 'Nilai ulangan berhasil disimpan',
            'data' => $quizScore
        ], 201);
    }

    public function bulkStoreQuizScores(Request $request)
    {
        $validated = $request->validate([
            'scores' => 'required|array',
            'scores.*.student_id' => 'required|exists:students,id',
            'scores.*.score' => 'required|numeric|min:0|max:100',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'quiz_number' => 'required|integer|min:1',
            'quiz_date' => 'required|date',
            'topic' => 'nullable|string',
        ]);

        $created = [];

        foreach ($validated['scores'] as $scoreData) {
            $quizScore = QuizScore::create([
                'student_id' => $scoreData['student_id'],
                'subject_id' => $validated['subject_id'],
                'teacher_id' => $validated['teacher_id'],
                'class_id' => $validated['class_id'],
                'academic_year_id' => $validated['academic_year_id'],
                'semester' => $validated['semester'],
                'quiz_number' => $validated['quiz_number'],
                'score' => $scoreData['score'],
                'quiz_date' => $validated['quiz_date'],
                'topic' => $validated['topic'] ?? null,
            ]);

            $created[] = $quizScore;

            // Auto calculate
            $this->scoringService->calculateFinalScore(
                $scoreData['student_id'],
                $validated['subject_id'],
                $validated['academic_year_id'],
                $validated['semester']
            );
        }

        return response()->json([
            'message' => count($created) . ' nilai ulangan berhasil disimpan',
            'data' => $created
        ], 201);
    }

    // ============================================
    // EXAM SCORES (UTS/UAS) - Readonly dari CBT
    // ============================================

    public function getExamScores(Request $request)
    {
        $query = ExamScore::with(['student', 'subject', 'class', 'syncedBy']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('exam_type')) {
            $query->where('exam_type', $request->exam_type);
        }

        return response()->json($query->orderBy('exam_date', 'desc')->paginate(50));
    }

    public function syncFromCBT(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'exam_type' => 'required|in:uts,uas',
        ]);

        $result = $this->scoringService->syncExamScoresFromCBT(
            $validated['academic_year_id'],
            $validated['semester'],
            $validated['exam_type']
        );

        if ($result['success']) {
            return response()->json([
                'message' => 'Sinkronisasi nilai dari CBT berhasil',
                'data' => $result
            ]);
        }

        return response()->json([
            'message' => 'Sinkronisasi gagal',
            'error' => $result['message']
        ], 422);
    }

    // ============================================
    // FINAL SCORES (NA) - Auto Calculate
    // ============================================

    public function getFinalScores(Request $request)
    {
        $query = FinalScore::with(['student', 'subject', 'class', 'kktpSetting']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        return response()->json($query->paginate(50));
    }

    public function calculateFinalScore(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $finalScore = $this->scoringService->calculateFinalScore(
            $validated['student_id'],
            $validated['subject_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        if ($finalScore) {
            return response()->json([
                'message' => 'Nilai akhir berhasil dihitung',
                'data' => $finalScore
            ]);
        }

        return response()->json([
            'message' => 'Nilai akhir belum bisa dihitung. Pastikan semua komponen nilai sudah lengkap.'
        ], 422);
    }

    public function calculateClassFinalScores(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $results = $this->scoringService->calculateClassFinalScores(
            $validated['class_id'],
            $validated['subject_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        return response()->json([
            'message' => 'Nilai akhir kelas berhasil dihitung',
            'data' => $results
        ]);
    }

    public function lockFinalScores(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $finalScores = FinalScore::where('class_id', $validated['class_id'])
            ->where('academic_year_id', $validated['academic_year_id'])
            ->where('semester', $validated['semester'])
            ->get();

        foreach ($finalScores as $finalScore) {
            $finalScore->lock(auth()->id());
        }

        return response()->json([
            'message' => count($finalScores) . ' nilai akhir berhasil dikunci'
        ]);
    }

    // ============================================
    // MONITORING
    // ============================================

    public function getTeacherMonitoring(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $monitoring = $this->scoringService->getTeacherScoreMonitoring(
            $validated['teacher_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        return response()->json($monitoring);
    }
}
