<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;

use App\Models\HomeroomNote;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use App\Models\Schedule;
use Illuminate\Http\Request;

class HomeroomNoteController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->first();

        // Kelas yang bisa diakses:
        // - Wali kelas: kelas perwaliannya
        // - Guru pengampu: kelas yang dia ajar
        // - Admin/Waka: semua kelas
        if ($user->hasAnyRole(['super_admin', 'waka_kurikulum'])) {
            $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        } else {
            $waliKelasIds = ClassRoom::where('wali_kelas_id', $user->id)->pluck('id');
            $mengajarIds = Schedule::where('teacher_id', $user->id)->where('is_active', true)->pluck('class_id')->unique();
            $allClassIds = $waliKelasIds->merge($mengajarIds)->unique();
            $classes = ClassRoom::whereIn('id', $allClassIds)->orderBy('nama_kelas')->get();
        }

        $myWaliClass = ClassRoom::where('wali_kelas_id', $user->id)->where('is_active', true)->first();
        $classId = $request->get('class_id', $myWaliClass?->id ?? $classes->first()?->id);
        $selectedClass = ClassRoom::find($classId);

        $students = $classId
            ? Student::where('class_id', $classId)->where('status', 'aktif')->orderBy('nama_lengkap')->get()
            : collect();

        // Ambil SEMUA catatan (dari wali kelas + guru pengampu)
        $allNotes = $academicYear
            ? HomeroomNote::with('teacher')
                ->where('academic_year_id', $academicYear->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->groupBy('student_id')
            : collect();

        // Catatan milik user ini
        $myNotes = $academicYear
            ? HomeroomNote::where('academic_year_id', $academicYear->id)
                ->where('teacher_id', $user->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id')
            : collect();

        $isWaliKelas = $myWaliClass && $myWaliClass->id == $classId;

        return view('homeroom.index', compact(
            'students', 'classes', 'selectedClass', 'classId',
            'academicYear', 'allNotes', 'myNotes', 'isWaliKelas', 'myWaliClass'
        ));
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

        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->first();
        if (!$academicYear) return back()->with('error', 'Tidak ada tahun ajaran aktif.');

        // Tentukan tipe: wali kelas atau guru pengampu
        $student = Student::findOrFail($request->student_id);
        $isWali = ClassRoom::where('id', $student->class_id)->where('wali_kelas_id', $user->id)->exists();

        HomeroomNote::updateOrCreate(
            [
                'student_id' => $request->student_id,
                'academic_year_id' => $academicYear->id,
                'teacher_id' => $user->id,
            ],
            [
                'tipe' => $isWali ? 'wali_kelas' : 'guru_pengampu',
                'catatan_akademik' => $request->catatan_akademik,
                'catatan_sikap' => $request->catatan_sikap,
                'catatan_kehadiran' => $request->catatan_kehadiran,
                'rekomendasi' => $request->rekomendasi,
            ]
        );

        return back()->with('success', 'Catatan berhasil disimpan.');
    }

    public function edit(Student $student)
    {
        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->first();

        // Catatan milik user ini
        $myNote = HomeroomNote::where('student_id', $student->id)
            ->where('academic_year_id', $academicYear?->id)
            ->where('teacher_id', $user->id)
            ->first();

        // Semua catatan dari guru lain (untuk wali kelas lihat)
        $otherNotes = HomeroomNote::with('teacher')
            ->where('student_id', $student->id)
            ->where('academic_year_id', $academicYear?->id)
            ->where('teacher_id', '!=', $user->id)
            ->get();

        $student->load('classRoom');
        $isWali = ClassRoom::where('id', $student->class_id)->where('wali_kelas_id', $user->id)->exists();

        return view('homeroom.form', compact('student', 'myNote', 'otherNotes', 'academicYear', 'isWali'));
    }

    public function destroy(HomeroomNote $note)
    {
        $note->delete();
        return back()->with('success', 'Catatan berhasil dihapus.');
    }
}




