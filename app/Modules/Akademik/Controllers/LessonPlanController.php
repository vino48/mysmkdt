<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;

use App\Models\LessonPlan;
use App\Models\Subject;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use App\Models\Schedule;
use Illuminate\Http\Request;

class LessonPlanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = LessonPlan::with(['subject', 'classRoom', 'academicYear']);

        if (!$user->hasAnyRole(['super_admin', 'waka_kurikulum', 'kepala_sekolah'])) {
            $query->where('teacher_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('topik', 'like', '%' . $request->search . '%')
                  ->orWhere('tujuan_pembelajaran', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $plans = $query->orderByDesc('created_at')->paginate(15);
        return view('lesson-plans.index', compact('plans'));
    }

    public function create()
    {
        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->first();

        if ($user->hasAnyRole(['super_admin', 'waka_kurikulum'])) {
            $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();
            $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        } else {
            $mySchedules = Schedule::where('teacher_id', $user->id)->where('is_active', true)->get();
            $subjects = Subject::whereIn('id', $mySchedules->pluck('subject_id')->unique())->orderBy('nama_mapel')->get();
            $classes = ClassRoom::whereIn('id', $mySchedules->pluck('class_id')->unique())->orderBy('nama_kelas')->get();
        }

        return view('lesson-plans.form', compact('subjects', 'classes', 'academicYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'judul_modul' => 'required|string|max:255',
            'capaian_pembelajaran' => 'required',
            'tujuan_pembelajaran' => 'required',
            'alur_tujuan_pembelajaran' => 'nullable',
            'materi_pembelajaran' => 'nullable',
            'metode_pembelajaran' => 'nullable',
            'media_sumber_belajar' => 'nullable',
            'langkah_pembelajaran' => 'nullable',
            'asesmen_formatif' => 'nullable',
            'asesmen_sumatif' => 'nullable',
            'profil_pelajar_pancasila' => 'nullable',
            'diferensiasi' => 'nullable',
            'alokasi_waktu' => 'required|integer|min:1',
            'fase' => 'nullable|in:E,F',
        ]);

        $academicYear = AcademicYear::where('is_active', true)->first();
        if (!$academicYear) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif. Silakan aktifkan terlebih dahulu.');
        }

        $validated['teacher_id'] = auth()->id();
        $validated['academic_year_id'] = $academicYear->id;
        $validated['status'] = 'draft';
        $validated['approved_by'] = null;
        $validated['approved_at'] = null;
        $validated['approval_note'] = null;
        $validated['rejected_by'] = null;
        $validated['rejected_at'] = null;
        $validated['rejection_note'] = null;

        LessonPlan::create($validated);
        return redirect()->route('lesson-plans.index')->with('success', 'Modul ajar berhasil disimpan.');
    }

    public function edit(LessonPlan $lessonPlan)
    {
        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->first();

        if ($user->hasAnyRole(['super_admin', 'waka_kurikulum'])) {
            $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();
            $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        } else {
            $mySchedules = Schedule::where('teacher_id', $user->id)->where('is_active', true)->get();
            $subjects = Subject::whereIn('id', $mySchedules->pluck('subject_id')->unique())->orderBy('nama_mapel')->get();
            $classes = ClassRoom::whereIn('id', $mySchedules->pluck('class_id')->unique())->orderBy('nama_kelas')->get();
        }

        return view('lesson-plans.form', compact('lessonPlan', 'subjects', 'classes', 'academicYear'));
    }

    public function update(Request $request, LessonPlan $lessonPlan)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'judul_modul' => 'required|string|max:255',
            'capaian_pembelajaran' => 'required',
            'tujuan_pembelajaran' => 'required',
            'alur_tujuan_pembelajaran' => 'nullable',
            'materi_pembelajaran' => 'nullable',
            'metode_pembelajaran' => 'nullable',
            'media_sumber_belajar' => 'nullable',
            'langkah_pembelajaran' => 'nullable',
            'asesmen_formatif' => 'nullable',
            'asesmen_sumatif' => 'nullable',
            'profil_pelajar_pancasila' => 'nullable',
            'diferensiasi' => 'nullable',
            'alokasi_waktu' => 'required|integer|min:1',
            'fase' => 'nullable|in:E,F',
            'status' => 'nullable|in:draft,final',
        ]);

        if (($validated['status'] ?? 'draft') !== 'final') {
            $validated['rejected_by'] = null;
            $validated['rejected_at'] = null;
            $validated['rejection_note'] = null;
        }

        $lessonPlan->update($validated);
        return redirect()->route('lesson-plans.index')->with('success', 'Modul ajar berhasil diperbarui.');
    }

    public function approve(LessonPlan $lessonPlan)
    {
        $lessonPlan->update([
            'status' => 'final',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejected_by' => null,
            'rejected_at' => null,
            'rejection_note' => null,
        ]);

        return back()->with('success', 'Modul ajar berhasil disetujui (status: final).');
    }

    public function reject(Request $request, LessonPlan $lessonPlan)
    {
        $request->validate([
            'rejection_note' => 'required|string|max:1000',
        ]);

        $lessonPlan->update([
            'status' => 'rejected',
            'rejected_by' => auth()->id(),
            'rejected_at' => now(),
            'rejection_note' => $request->rejection_note,
        ]);

        return back()->with('success', 'Modul ajar berhasil ditolak dan dikembalikan ke guru.');
    }

    public function pdf(LessonPlan $lessonPlan)
    {
        $lessonPlan->load(['subject', 'classRoom', 'academicYear']);
        $teacher = \App\Models\User::find($lessonPlan->teacher_id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.lesson-plan', compact('lessonPlan', 'teacher'));
        return $pdf->download('modul-ajar-' . \Str::slug($lessonPlan->judul_modul) . '.pdf');
    }

    public function destroy(LessonPlan $lessonPlan)
    {
        $lessonPlan->delete();
        return redirect()->route('lesson-plans.index')->with('success', 'RPP berhasil dihapus.');
    }
}




