<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\StudentScore;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use App\Models\StudentAchievement;
use App\Models\AcademicYear;
use App\Models\Subject;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('classRoom.competencySkill');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->orderBy('nama_lengkap')->paginate(25);
        $classes = ClassRoom::orderBy('nama_kelas')->get();

        return view('master.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        return view('master.students.form', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students',
            'nisn' => 'nullable|unique:students',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            'email' => 'nullable|email',
            'nama_ayah' => 'nullable',
            'nama_ibu' => 'nullable',
            'no_hp_ortu' => 'nullable',
            'class_id' => 'nullable|exists:classes,id',
            'tahun_masuk' => 'required',
        ]);

        $validated['external_id'] = 'LOCAL-' . uniqid();
        $validated['sync_status'] = 'local';

        Student::create($validated);
        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load('classRoom.competencySkill', 'scores.subject');
        $academicYear = AcademicYear::where('is_active', true)->first();

        // Nilai per mapel
        $scores = $student->scores()
            ->where('academic_year_id', $academicYear?->id)
            ->with('subject')
            ->get()
            ->groupBy('subject_id');

        // Rekap absensi bulan ini
        $attendanceSummary = StudentAttendance::where('student_id', $student->id)
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        // Pelanggaran
        $violations = StudentViolation::where('student_id', $student->id)
            ->orderByDesc('tanggal')->take(5)->get();
        $totalPoin = StudentViolation::where('student_id', $student->id)->sum('poin');

        // Prestasi
        $achievements = StudentAchievement::where('student_id', $student->id)
            ->orderByDesc('tanggal')->take(5)->get();

        return view('master.students.show', compact('student', 'scores', 'attendanceSummary', 'academicYear', 'violations', 'totalPoin', 'achievements'));
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        return view('master.students.form', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nisn' => 'nullable|unique:students,nisn,' . $student->id,
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable',
            'alamat' => 'nullable',
            'no_hp' => 'nullable',
            'email' => 'nullable|email',
            'nama_ayah' => 'nullable',
            'nama_ibu' => 'nullable',
            'no_hp_ortu' => 'nullable',
            'class_id' => 'nullable|exists:classes,id',
            'tahun_masuk' => 'required',
        ]);

        $student->update($validated);
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus.');
    }
}
