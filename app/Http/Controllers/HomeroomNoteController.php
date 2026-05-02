<?php

namespace App\Http\Controllers;

use App\Models\HomeroomNote;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class HomeroomNoteController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->first();

        // Wali kelas hanya lihat kelas perwaliannya
        $myClass = ClassRoom::where('wali_kelas_id', $user->id)->where('is_active', true)->first();

        if (!$myClass && !$user->hasAnyRole(['super_admin', 'waka_kurikulum'])) {
            return view('homeroom.index', ['students' => collect(), 'myClass' => null, 'academicYear' => $academicYear, 'notes' => collect()]);
        }

        // Admin bisa pilih kelas
        $classId = $request->get('class_id', $myClass?->id);
        $classes = $user->hasAnyRole(['super_admin', 'waka_kurikulum'])
            ? ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get()
            : collect([$myClass])->filter();

        $selectedClass = ClassRoom::find($classId);
        $students = $classId ? Student::where('class_id', $classId)->where('status', 'aktif')->orderBy('nama_lengkap')->get() : collect();

        $notes = $academicYear ? HomeroomNote::where('academic_year_id', $academicYear->id)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id') : collect();

        return view('homeroom.index', compact('students', 'myClass', 'selectedClass', 'classes', 'academicYear', 'notes', 'classId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'catatan_akademik' => 'nullable',
            'catatan_sikap' => 'nullable',
            'catatan_kehadiran' => 'nullable',
            'rekomendasi' => 'nullable',
        ]);

        $academicYear = AcademicYear::where('is_active', true)->first();
        if (!$academicYear) return back()->with('error', 'Tidak ada tahun ajaran aktif.');

        HomeroomNote::updateOrCreate(
            ['student_id' => $request->student_id, 'academic_year_id' => $academicYear->id],
            [
                'teacher_id' => auth()->id(),
                'catatan_akademik' => $request->catatan_akademik,
                'catatan_sikap' => $request->catatan_sikap,
                'catatan_kehadiran' => $request->catatan_kehadiran,
                'rekomendasi' => $request->rekomendasi,
            ]
        );

        return back()->with('success', 'Catatan wali kelas berhasil disimpan.');
    }

    public function edit(Student $student)
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $note = HomeroomNote::where('student_id', $student->id)
            ->where('academic_year_id', $academicYear?->id)
            ->first();

        $student->load('classRoom');
        return view('homeroom.form', compact('student', 'note', 'academicYear'));
    }
}
