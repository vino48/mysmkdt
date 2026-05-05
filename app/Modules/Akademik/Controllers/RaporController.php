<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\StudentScore;
use App\Models\AcademicYear;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RaporController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        $academicYear = AcademicYear::where('is_active', true)->first();
        $selectedClassId = $request->get('class_id');
        $students = collect();
        $selectedClass = null;

        if ($selectedClassId) {
            $selectedClass = ClassRoom::with('competencySkill')->find($selectedClassId);
            $students = Student::where('class_id', $selectedClassId)
                ->where('status', 'aktif')
                ->orderBy('nama_lengkap')
                ->get();
        }

        return view('rapor.index', compact('classes', 'academicYear', 'selectedClassId', 'selectedClass', 'students'));
    }

    public function print(Request $request)
    {
        $request->validate(['student_id' => 'required|exists:students,id']);

        $student = Student::with('classRoom.competencySkill')->findOrFail($request->student_id);
        $academicYear = AcademicYear::where('is_active', true)->first();

        $scores = StudentScore::with('subject')
            ->where('student_id', $student->id)
            ->where('academic_year_id', $academicYear?->id)
            ->get()
            ->groupBy('subject_id');

        $subjects = Subject::where('is_active', true)->orderBy('kategori')->orderBy('nama_mapel')->get();

        $pdf = Pdf::loadView('pdf.student-report', compact('student', 'academicYear', 'scores', 'subjects'));
        return $pdf->download('rapor-' . $student->nis . '.pdf');
    }

    public function printBulk(Request $request)
    {
        $request->validate(['class_id' => 'required|exists:classes,id']);

        $students = Student::with('classRoom.competencySkill')
            ->where('class_id', $request->class_id)
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();

        $academicYear = AcademicYear::where('is_active', true)->first();
        $subjects = Subject::where('is_active', true)->orderBy('kategori')->orderBy('nama_mapel')->get();

        $allScores = StudentScore::whereIn('student_id', $students->pluck('id'))
            ->where('academic_year_id', $academicYear?->id)
            ->with('subject')
            ->get()
            ->groupBy('student_id');

        $pdf = Pdf::loadView('pdf.rapor-bulk', compact('students', 'academicYear', 'subjects', 'allScores'));
        $pdf->setPaper('A4', 'portrait');

        $class = ClassRoom::find($request->class_id);
        return $pdf->download('rapor-kelas-' . $class->nama_kelas . '.pdf');
    }
}




