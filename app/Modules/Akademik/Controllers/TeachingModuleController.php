<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TeachingModule;
use App\Models\LearningAchievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeachingModuleController extends Controller
{
    public function index(Request $request)
    {
        $query = TeachingModule::with([
            'learningAchievement.subject',
            'teacher.user',
            'subject',
            'academicYear',
            'approver'
        ])->orderBy('created_at', 'desc');

        if ($request->filled('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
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

        $modules = $query->paginate(20);

        return response()->json($modules);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'learning_achievement_id' => 'required|exists:learning_achievements,id',
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
            'module_title' => 'required|string|max:255',
            'semester' => 'required|in:ganjil,genap',
            'academic_year_id' => 'required|exists:academic_years,id',
            'phase_grade' => 'required|string',
            'time_allocation' => 'required|integer|min:1',
            'cp_element' => 'nullable|string',
            'initial_competency' => 'nullable|string',
            'facilities_infrastructure' => 'nullable|string',
            'learning_resources' => 'nullable|string',
            'student_count' => 'nullable|integer',
            'student_characteristics' => 'nullable|string',
            'learning_model' => 'nullable|string',
            'learning_objectives_list' => 'nullable|array',
            'meaningful_understanding' => 'nullable|string',
            'trigger_questions' => 'nullable|string',
            'learning_activities' => 'nullable|array',
            'assessment' => 'nullable|array',
            'enrichment_remedial' => 'nullable|string',
            'teacher_reflection' => 'nullable|string',
            'attachments' => 'nullable|array',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $validated['institution'] = 'SMK Darut Taqwa Purwosari';
        $validated['status'] = 'draft';

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('teaching-modules', 'public');
            $validated['file_path'] = $path;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        $module = TeachingModule::create($validated);

        return response()->json([
            'message' => 'Modul Ajar berhasil dibuat',
            'data' => $module->load(['learningAchievement', 'teacher', 'subject', 'academicYear'])
        ], 201);
    }

    public function show(TeachingModule $teachingModule)
    {
        $teachingModule->load([
            'learningAchievement.subject',
            'teacher.user',
            'subject',
            'academicYear',
            'approver'
        ]);

        return response()->json($teachingModule);
    }

    public function update(Request $request, TeachingModule $teachingModule)
    {
        $validated = $request->validate([
            'module_title' => 'sometimes|string|max:255',
            'phase_grade' => 'sometimes|string',
            'time_allocation' => 'sometimes|integer|min:1',
            'cp_element' => 'nullable|string',
            'initial_competency' => 'nullable|string',
            'facilities_infrastructure' => 'nullable|string',
            'learning_resources' => 'nullable|string',
            'student_count' => 'nullable|integer',
            'student_characteristics' => 'nullable|string',
            'learning_model' => 'nullable|string',
            'learning_objectives_list' => 'nullable|array',
            'meaningful_understanding' => 'nullable|string',
            'trigger_questions' => 'nullable|string',
            'learning_activities' => 'nullable|array',
            'assessment' => 'nullable|array',
            'enrichment_remedial' => 'nullable|string',
            'teacher_reflection' => 'nullable|string',
            'attachments' => 'nullable|array',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        if ($request->hasFile('file')) {
            // Delete old file
            if ($teachingModule->file_path && Storage::disk('public')->exists($teachingModule->file_path)) {
                Storage::disk('public')->delete($teachingModule->file_path);
            }

            $file = $request->file('file');
            $path = $file->store('teaching-modules', 'public');
            $validated['file_path'] = $path;
            $validated['file_name'] = $file->getClientOriginalName();
            $validated['file_size'] = $file->getSize();
        }

        $teachingModule->update($validated);

        return response()->json([
            'message' => 'Modul Ajar berhasil diperbarui',
            'data' => $teachingModule
        ]);
    }

    public function destroy(TeachingModule $teachingModule)
    {
        $teachingModule->delete();

        return response()->json([
            'message' => 'Modul Ajar berhasil dihapus'
        ]);
    }

    public function submit(TeachingModule $teachingModule)
    {
        if ($teachingModule->status !== 'draft') {
            return response()->json([
                'message' => 'Hanya Modul Ajar dengan status draft yang bisa diajukan'
            ], 422);
        }

        $teachingModule->update(['status' => 'submitted']);

        return response()->json([
            'message' => 'Modul Ajar berhasil diajukan untuk approval',
            'data' => $teachingModule
        ]);
    }

    public function approve(Request $request, TeachingModule $teachingModule)
    {
        if ($teachingModule->status !== 'submitted') {
            return response()->json([
                'message' => 'Hanya Modul Ajar dengan status submitted yang bisa disetujui'
            ], 422);
        }

        $teachingModule->approve(auth()->id());

        return response()->json([
            'message' => 'Modul Ajar berhasil disetujui',
            'data' => $teachingModule->load('approver')
        ]);
    }

    public function reject(Request $request, TeachingModule $teachingModule)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10'
        ]);

        if ($teachingModule->status !== 'submitted') {
            return response()->json([
                'message' => 'Hanya Modul Ajar dengan status submitted yang bisa ditolak'
            ], 422);
        }

        $teachingModule->reject(auth()->id(), $validated['rejection_reason']);

        return response()->json([
            'message' => 'Modul Ajar ditolak',
            'data' => $teachingModule->load('approver')
        ]);
    }

    public function downloadFile(TeachingModule $teachingModule)
    {
        if (!$teachingModule->file_path || !Storage::disk('public')->exists($teachingModule->file_path)) {
            return response()->json([
                'message' => 'File tidak ditemukan'
            ], 404);
        }

        return Storage::disk('public')->download(
            $teachingModule->file_path,
            $teachingModule->file_name
        );
    }

    public function getMonitoring(Request $request)
    {
        $query = TeachingModule::with(['teacher.user', 'subject', 'academicYear'])
            ->selectRaw('
                teacher_id,
                subject_id,
                academic_year_id,
                semester,
                COUNT(*) as total_modules,
                SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved_count,
                SUM(CASE WHEN status = "submitted" THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected_count,
                SUM(CASE WHEN status = "draft" THEN 1 ELSE 0 END) as draft_count
            ')
            ->groupBy('teacher_id', 'subject_id', 'academic_year_id', 'semester');

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $monitoring = $query->get();

        return response()->json($monitoring);
    }
}
