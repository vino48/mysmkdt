<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CompetencyReport;
use App\Models\P5Assessment;
use App\Models\HomeroomComment;
use App\Models\PklReport;
use App\Models\ReportCardGeneration;
use App\Services\ReportCardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportCardController extends Controller
{
    protected $reportCardService;

    public function __construct(ReportCardService $reportCardService)
    {
        $this->reportCardService = $reportCardService;
    }

    // ============================================
    // COMPETENCY REPORTS
    // ============================================

    public function getCompetencyReports(Request $request)
    {
        $query = CompetencyReport::with(['student', 'competencySkill', 'academicYear']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        return response()->json($query->paginate(50));
    }

    public function storeCompetencyReport(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'competency_skill_id' => 'required|exists:competency_skills,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'element_name' => 'required|string',
            'achievement_status' => 'required|in:belum,selesai',
            'completion_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $report = CompetencyReport::create($validated);

        return response()->json([
            'message' => 'Rapor kompetensi berhasil disimpan',
            'data' => $report
        ], 201);
    }

    // ============================================
    // P5 ASSESSMENTS
    // ============================================

    public function getP5Assessments(Request $request)
    {
        $query = P5Assessment::with(['student', 'class', 'academicYear', 'assessor']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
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

    public function storeP5Assessment(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'dimension' => 'required|in:beriman_bertaqwa,berkebinekaan_global,gotong_royong,mandiri,bernalar_kritis,kreatif',
            'achievement' => 'required|in:MB,BSH,SB',
            'description' => 'required|string',
        ]);

        $validated['assessed_by'] = auth()->id();

        $assessment = P5Assessment::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'semester' => $validated['semester'],
                'dimension' => $validated['dimension'],
                'academic_year_id' => $validated['academic_year_id'],
            ],
            $validated
        );

        return response()->json([
            'message' => 'Penilaian P5 berhasil disimpan',
            'data' => $assessment
        ], 201);
    }

    public function bulkStoreP5Assessments(Request $request)
    {
        $validated = $request->validate([
            'assessments' => 'required|array',
            'assessments.*.student_id' => 'required|exists:students,id',
            'assessments.*.dimension' => 'required|in:beriman_bertaqwa,berkebinekaan_global,gotong_royong,mandiri,bernalar_kritis,kreatif',
            'assessments.*.achievement' => 'required|in:MB,BSH,SB',
            'assessments.*.description' => 'required|string',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $created = [];

        foreach ($validated['assessments'] as $assessmentData) {
            $assessment = P5Assessment::updateOrCreate(
                [
                    'student_id' => $assessmentData['student_id'],
                    'semester' => $validated['semester'],
                    'dimension' => $assessmentData['dimension'],
                    'academic_year_id' => $validated['academic_year_id'],
                ],
                [
                    'class_id' => $validated['class_id'],
                    'achievement' => $assessmentData['achievement'],
                    'description' => $assessmentData['description'],
                    'assessed_by' => auth()->id(),
                ]
            );

            $created[] = $assessment;
        }

        return response()->json([
            'message' => count($created) . ' penilaian P5 berhasil disimpan',
            'data' => $created
        ], 201);
    }

    // ============================================
    // HOMEROOM COMMENTS
    // ============================================

    public function getHomeroomComments(Request $request)
    {
        $query = HomeroomComment::with(['student', 'class', 'academicYear', 'homeroomTeacher.user']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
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

    public function storeHomeroomComment(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
            'academic_comment' => 'required|string',
            'character_comment' => 'required|string',
            'suggestion' => 'nullable|string',
            'homeroom_teacher_id' => 'required|exists:teachers,id',
        ]);

        $comment = HomeroomComment::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'semester' => $validated['semester'],
                'academic_year_id' => $validated['academic_year_id'],
            ],
            $validated
        );

        return response()->json([
            'message' => 'Catatan wali kelas berhasil disimpan',
            'data' => $comment
        ], 201);
    }

    // ============================================
    // PKL REPORTS
    // ============================================

    public function getPklReports(Request $request)
    {
        $query = PklReport::with(['student', 'academicYear']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        return response()->json($query->paginate(50));
    }

    public function storePklReport(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'company_name' => 'required|string',
            'company_address' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'score' => 'nullable|numeric|min:0|max:100',
            'grade' => 'nullable|in:A,B,C,D',
            'description' => 'nullable|string',
            'supervisor_notes' => 'nullable|string',
        ]);

        $report = PklReport::create($validated);
        $report->calculateDuration();

        return response()->json([
            'message' => 'Laporan PKL berhasil disimpan',
            'data' => $report
        ], 201);
    }

    // ============================================
    // GENERATE E-RAPOR
    // ============================================

    public function checkCompleteness(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $completeness = $this->reportCardService->checkReportCompleteness(
            $validated['student_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        return response()->json($completeness);
    }

    public function generateReportCard(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        // Check completeness
        $completeness = $this->reportCardService->checkReportCompleteness(
            $validated['student_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        if (!$completeness['is_complete']) {
            return response()->json([
                'message' => 'Data rapor belum lengkap',
                'completeness' => $completeness
            ], 422);
        }

        $generation = $this->reportCardService->generateReportCard(
            $validated['student_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        return response()->json([
            'message' => 'E-Rapor berhasil di-generate',
            'data' => $generation
        ]);
    }

    public function generateClassReportCards(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $results = $this->reportCardService->generateClassReportCards(
            $validated['class_id'],
            $validated['academic_year_id'],
            $validated['semester']
        );

        $successCount = collect($results)->where('status', 'success')->count();
        $failedCount = collect($results)->where('status', 'failed')->count();

        return response()->json([
            'message' => "Generate rapor kelas selesai. Berhasil: {$successCount}, Gagal: {$failedCount}",
            'data' => $results
        ]);
    }

    public function getGenerations(Request $request)
    {
        $query = ReportCardGeneration::with(['student', 'class', 'academicYear', 'generator']);

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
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

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->orderBy('generated_at', 'desc')->paginate(50));
    }

    public function downloadReportCard(ReportCardGeneration $generation)
    {
        if (!Storage::exists($generation->file_path)) {
            return response()->json([
                'message' => 'File rapor tidak ditemukan'
            ], 404);
        }

        return Storage::download($generation->file_path, $generation->file_name);
    }

    public function publishReportCard(ReportCardGeneration $generation)
    {
        $generation->publish(auth()->id());

        return response()->json([
            'message' => 'E-Rapor berhasil dipublikasikan',
            'data' => $generation
        ]);
    }
}
