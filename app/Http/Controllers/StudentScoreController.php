<?php

namespace App\Http\Controllers;

use App\Models\StudentScore;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use App\Models\Schedule;
use Illuminate\Http\Request;

class StudentScoreController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Guru hanya lihat kelas & mapel yang dia ajar
        if ($user->hasAnyRole(['super_admin', 'waka_kurikulum', 'kepala_sekolah'])) {
            $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
            $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();
        } else {
            $mySchedules = Schedule::where('teacher_id', $user->id)->where('is_active', true)->get();
            $classes = ClassRoom::whereIn('id', $mySchedules->pluck('class_id')->unique())->orderBy('nama_kelas')->get();
            $subjects = Subject::whereIn('id', $mySchedules->pluck('subject_id')->unique())->orderBy('nama_mapel')->get();
        }
        $academicYear = AcademicYear::where('is_active', true)->first();

        $scores = collect();
        $selectedClass = null;
        $selectedSubject = null;

        if ($request->filled('class_id') && $request->filled('subject_id') && $academicYear) {
            $selectedClass = ClassRoom::find($request->class_id);
            $selectedSubject = Subject::find($request->subject_id);

            $studentIds = Student::where('class_id', $request->class_id)->pluck('id');

            $scores = StudentScore::with('student')
                ->where('subject_id', $request->subject_id)
                ->where('academic_year_id', $academicYear->id)
                ->whereIn('student_id', $studentIds)
                ->orderBy('jenis_penilaian')
                ->get()
                ->groupBy('student_id');

            // Get all students in class for display
            $students = Student::where('class_id', $request->class_id)
                ->where('status', 'aktif')
                ->orderBy('nama_lengkap')
                ->get();
        } else {
            $students = collect();
        }

        return view('scores.index', compact('classes', 'subjects', 'scores', 'students', 'selectedClass', 'selectedSubject', 'academicYear'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();

        if ($user->hasAnyRole(['super_admin', 'waka_kurikulum', 'kepala_sekolah'])) {
            $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
            $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();
        } else {
            $mySchedules = Schedule::where('teacher_id', $user->id)->where('is_active', true)->get();
            $classes = ClassRoom::whereIn('id', $mySchedules->pluck('class_id')->unique())->orderBy('nama_kelas')->get();
            $subjects = Subject::whereIn('id', $mySchedules->pluck('subject_id')->unique())->orderBy('nama_mapel')->get();
        }

        $academicYear = AcademicYear::where('is_active', true)->first();

        $students = collect();
        if ($request->filled('class_id')) {
            $students = Student::where('class_id', $request->class_id)
                ->where('status', 'aktif')
                ->orderBy('nama_lengkap')
                ->get();
        }

        return view('scores.form', compact('classes', 'subjects', 'students', 'academicYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'jenis_penilaian' => 'required|in:tugas,uts,uas,praktik',
            'scores' => 'required|array',
            'scores.*.student_id' => 'required|exists:students,id',
            'scores.*.nilai' => 'nullable|numeric|min:0|max:100',
        ]);

        foreach ($validated['scores'] as $scoreData) {
            if ($scoreData['nilai'] !== null && $scoreData['nilai'] !== '') {
                StudentScore::updateOrCreate(
                    [
                        'student_id' => $scoreData['student_id'],
                        'subject_id' => $validated['subject_id'],
                        'academic_year_id' => $validated['academic_year_id'],
                        'jenis_penilaian' => $validated['jenis_penilaian'],
                        'teacher_id' => auth()->id(),
                    ],
                    [
                        'nilai' => $scoreData['nilai'],
                        'predikat' => $this->getPredikat($scoreData['nilai']),
                    ]
                );
            }
        }

        return redirect()->route('scores.index', [
            'class_id' => $request->class_id,
            'subject_id' => $validated['subject_id'],
        ])->with('success', 'Nilai berhasil disimpan.');
    }

    public function destroy(StudentScore $score)
    {
        $classId = $score->student->class_id;
        $subjectId = $score->subject_id;
        $score->delete();

        return redirect()->route('scores.index', [
            'class_id' => $classId,
            'subject_id' => $subjectId,
        ])->with('success', 'Nilai berhasil dihapus.');
    }

    private function getPredikat($nilai): string
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        return 'D';
    }
}
