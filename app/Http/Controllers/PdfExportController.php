<?php

namespace App\Http\Controllers;

use App\Models\AttendanceStructural;
use App\Models\Student;
use App\Models\StudentScore;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\AcademicYear;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PdfExportController extends Controller
{
    public function attendanceReport(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $startDate = Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $attendances = AttendanceStructural::with('user')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('user_id')
            ->orderBy('tanggal')
            ->get()
            ->groupBy('user_id');

        $pdf = Pdf::loadView('pdf.attendance-report', compact('attendances', 'bulan', 'startDate', 'endDate'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('rekap-absensi-' . $bulan . '.pdf');
    }

    public function studentReport(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $student = Student::with('classRoom.competencySkill')->findOrFail($request->student_id);
        $academicYear = AcademicYear::where('is_active', true)->first();

        $scores = StudentScore::with('subject')
            ->where('student_id', $student->id)
            ->where('academic_year_id', $academicYear?->id)
            ->get()
            ->groupBy('subject_id');

        $subjects = Subject::where('is_active', true)->orderBy('kategori')->orderBy('nama_mapel')->get();

        $pdf = Pdf::loadView('pdf.student-report', compact('student', 'academicYear', 'scores', 'subjects'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('rapor-' . $student->nis . '.pdf');
    }

    public function scheduleReport(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
        ]);

        $classId = $request->get('class_id');
        $class = ClassRoom::with('competencySkill')->findOrFail($classId);
        $academicYear = AcademicYear::where('is_active', true)->first();

        if (!$academicYear) {
            abort(404, 'Tahun ajaran aktif tidak ditemukan');
        }

        $schedules = \App\Models\Schedule::with(['subject', 'teacher'])
            ->where('academic_year_id', $academicYear->id)
            ->where('class_id', $classId)
            ->orderByRaw("CASE hari WHEN 'Sabtu' THEN 1 WHEN 'Ahad' THEN 2 WHEN 'Senin' THEN 3 WHEN 'Selasa' THEN 4 WHEN 'Rabu' THEN 5 WHEN 'Kamis' THEN 6 END")
            ->orderBy('jam_ke')
            ->get();

        $pdf = Pdf::loadView('pdf.schedule-report', compact('class', 'academicYear', 'schedules'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('jadwal-' . $class->nama_kelas . '.pdf');
    }

    public function teacherScheduleReport(Request $request)
    {
        $teacherId = $request->get('teacher_id', auth()->id());
        $teacher = \App\Models\User::findOrFail($teacherId);
        $academicYear = AcademicYear::where('is_active', true)->first();

        $schedules = \App\Models\Schedule::with(['subject', 'classRoom'])
            ->where('academic_year_id', $academicYear?->id)
            ->where('teacher_id', $teacherId)
            ->where('is_active', true)
            ->orderByRaw("CASE hari WHEN 'Sabtu' THEN 1 WHEN 'Ahad' THEN 2 WHEN 'Senin' THEN 3 WHEN 'Selasa' THEN 4 WHEN 'Rabu' THEN 5 WHEN 'Kamis' THEN 6 END")
            ->orderBy('jam_ke')
            ->get();

        $pdf = Pdf::loadView('pdf.teacher-schedule', compact('teacher', 'academicYear', 'schedules'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('jadwal-guru-' . str_replace(' ', '-', $teacher->nama_lengkap) . '.pdf');
    }
}
