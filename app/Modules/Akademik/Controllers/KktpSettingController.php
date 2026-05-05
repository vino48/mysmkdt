<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\KktpSetting;
use App\Models\Subject;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class KktpSettingController extends Controller
{
    public function index(Request $request)
    {
        $query = KktpSetting::with(['subject', 'academicYear', 'establishedBy'])
            ->orderBy('established_date', 'desc');

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('grade_level')) {
            $query->where('grade_level', $request->grade_level);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        $settings = $query->paginate(20);

        return response()->json($settings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade_level' => 'required|in:X,XI,XII',
            'semester' => 'required|in:ganjil,genap',
            'academic_year_id' => 'required|exists:academic_years,id',
            'grade_a_min' => 'nullable|integer|min:0|max:100',
            'grade_a_max' => 'nullable|integer|min:0|max:100',
            'grade_b_min' => 'nullable|integer|min:0|max:100',
            'grade_b_max' => 'nullable|integer|min:0|max:100',
            'grade_c_min' => 'nullable|integer|min:0|max:100',
            'grade_c_max' => 'nullable|integer|min:0|max:100',
            'grade_d_max' => 'nullable|integer|min:0|max:100',
            'daily_score_weight' => 'nullable|numeric|min:0|max:100',
            'quiz_score_weight' => 'nullable|numeric|min:0|max:100',
            'midterm_weight' => 'nullable|numeric|min:0|max:100',
            'final_weight' => 'nullable|numeric|min:0|max:100',
            'min_daily_scores' => 'nullable|integer|min:1',
            'min_quiz_scores' => 'nullable|integer|min:1',
            'remedial_threshold' => 'nullable|integer|min:0|max:100',
            'enrichment_threshold' => 'nullable|integer|min:0|max:100',
            'meeting_date' => 'nullable|date',
            'meeting_notes' => 'nullable|string',
            'established_date' => 'required|date',
        ]);

        // Validasi total bobot = 100%
        $totalWeight = ($validated['daily_score_weight'] ?? 25) +
                       ($validated['quiz_score_weight'] ?? 25) +
                       ($validated['midterm_weight'] ?? 20) +
                       ($validated['final_weight'] ?? 30);

        if ($totalWeight != 100) {
            return response()->json([
                'message' => 'Total bobot penilaian harus 100%',
                'current_total' => $totalWeight
            ], 422);
        }

        $validated['established_by'] = auth()->id();

        $setting = KktpSetting::create($validated);

        return response()->json([
            'message' => 'KKTP berhasil dibuat',
            'data' => $setting->load(['subject', 'academicYear', 'establishedBy'])
        ], 201);
    }

    public function show(KktpSetting $kktpSetting)
    {
        $kktpSetting->load(['subject', 'academicYear', 'establishedBy']);

        return response()->json($kktpSetting);
    }

    public function update(Request $request, KktpSetting $kktpSetting)
    {
        $validated = $request->validate([
            'grade_a_min' => 'sometimes|integer|min:0|max:100',
            'grade_a_max' => 'sometimes|integer|min:0|max:100',
            'grade_b_min' => 'sometimes|integer|min:0|max:100',
            'grade_b_max' => 'sometimes|integer|min:0|max:100',
            'grade_c_min' => 'sometimes|integer|min:0|max:100',
            'grade_c_max' => 'sometimes|integer|min:0|max:100',
            'grade_d_max' => 'sometimes|integer|min:0|max:100',
            'daily_score_weight' => 'sometimes|numeric|min:0|max:100',
            'quiz_score_weight' => 'sometimes|numeric|min:0|max:100',
            'midterm_weight' => 'sometimes|numeric|min:0|max:100',
            'final_weight' => 'sometimes|numeric|min:0|max:100',
            'min_daily_scores' => 'sometimes|integer|min:1',
            'min_quiz_scores' => 'sometimes|integer|min:1',
            'remedial_threshold' => 'sometimes|integer|min:0|max:100',
            'enrichment_threshold' => 'sometimes|integer|min:0|max:100',
            'meeting_date' => 'sometimes|date',
            'meeting_notes' => 'sometimes|string',
            'established_date' => 'sometimes|date',
        ]);

        // Validasi total bobot jika ada perubahan bobot
        if (isset($validated['daily_score_weight']) || isset($validated['quiz_score_weight']) ||
            isset($validated['midterm_weight']) || isset($validated['final_weight'])) {
            
            $totalWeight = ($validated['daily_score_weight'] ?? $kktpSetting->daily_score_weight) +
                           ($validated['quiz_score_weight'] ?? $kktpSetting->quiz_score_weight) +
                           ($validated['midterm_weight'] ?? $kktpSetting->midterm_weight) +
                           ($validated['final_weight'] ?? $kktpSetting->final_weight);

            if ($totalWeight != 100) {
                return response()->json([
                    'message' => 'Total bobot penilaian harus 100%',
                    'current_total' => $totalWeight
                ], 422);
            }
        }

        $kktpSetting->update($validated);

        return response()->json([
            'message' => 'KKTP berhasil diperbarui',
            'data' => $kktpSetting
        ]);
    }

    public function destroy(KktpSetting $kktpSetting)
    {
        $kktpSetting->delete();

        return response()->json([
            'message' => 'KKTP berhasil dihapus'
        ]);
    }

    public function calculateScore(Request $request, KktpSetting $kktpSetting)
    {
        $validated = $request->validate([
            'daily_scores' => 'required|array|min:' . $kktpSetting->min_daily_scores,
            'daily_scores.*' => 'numeric|min:0|max:100',
            'quiz_scores' => 'required|array|min:' . $kktpSetting->min_quiz_scores,
            'quiz_scores.*' => 'numeric|min:0|max:100',
            'midterm_score' => 'required|numeric|min:0|max:100',
            'final_score' => 'required|numeric|min:0|max:100',
        ]);

        $avgDaily = array_sum($validated['daily_scores']) / count($validated['daily_scores']);
        $avgQuiz = array_sum($validated['quiz_scores']) / count($validated['quiz_scores']);

        $finalScore = $kktpSetting->calculateFinalScore(
            $avgDaily,
            $avgQuiz,
            $validated['midterm_score'],
            $validated['final_score']
        );

        $predicate = $kktpSetting->getGradePredicat($finalScore);
        $description = $kktpSetting->getGradeDescription($predicate);

        return response()->json([
            'avg_daily' => round($avgDaily, 2),
            'avg_quiz' => round($avgQuiz, 2),
            'midterm' => $validated['midterm_score'],
            'final' => $validated['final_score'],
            'final_score' => $finalScore,
            'predicate' => $predicate,
            'description' => $description,
            'needs_remedial' => $kktpSetting->needsRemedial($finalScore),
            'needs_enrichment' => $kktpSetting->needsEnrichment($finalScore),
        ]);
    }

    public function getBySubjectAndGrade(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'grade_level' => 'required|in:X,XI,XII',
            'semester' => 'required|in:ganjil,genap',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $setting = KktpSetting::where($validated)->first();

        if (!$setting) {
            return response()->json([
                'message' => 'KKTP tidak ditemukan untuk kriteria tersebut'
            ], 404);
        }

        return response()->json($setting->load(['subject', 'academicYear', 'establishedBy']));
    }
}
