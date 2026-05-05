<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;
use App\Models\StudentAttendance;
use App\Models\Student;
use App\Models\ClassRoom;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentAttendanceReportController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $selectedClassId = $request->get('class_id');
        $students = collect();
        $attendanceData = collect();
        $selectedClass = null;

        if ($selectedClassId) {
            $selectedClass = ClassRoom::find($selectedClassId);
            $students = Student::where('class_id', $selectedClassId)
                ->where('status', 'aktif')
                ->orderBy('nama_lengkap')
                ->get();

            $startDate = Carbon::parse($bulan . '-01');
            $endDate = $startDate->copy()->endOfMonth();

            $attendanceData = StudentAttendance::where('class_id', $selectedClassId)
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->get()
                ->groupBy('student_id')
                ->map(function ($records) {
                    return [
                        'hadir' => $records->where('status', 'hadir')->count(),
                        'izin' => $records->where('status', 'izin')->count(),
                        'sakit' => $records->where('status', 'sakit')->count(),
                        'alpha' => $records->where('status', 'alpha')->count(),
                        'total' => $records->count(),
                    ];
                });
        }

        return view('student-attendance.report', compact('classes', 'bulan', 'selectedClassId', 'selectedClass', 'students', 'attendanceData'));
    }

    public function pdf(Request $request)
    {
        $request->validate(['class_id' => 'required', 'bulan' => 'required']);

        $class = ClassRoom::with('competencySkill')->findOrFail($request->class_id);
        $bulan = $request->bulan;
        $startDate = Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $students = Student::where('class_id', $class->id)->where('status', 'aktif')->orderBy('nama_lengkap')->get();

        $attendanceData = StudentAttendance::where('class_id', $class->id)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->get()
            ->groupBy('student_id')
            ->map(fn($r) => [
                'hadir' => $r->where('status', 'hadir')->count(),
                'izin' => $r->where('status', 'izin')->count(),
                'sakit' => $r->where('status', 'sakit')->count(),
                'alpha' => $r->where('status', 'alpha')->count(),
            ]);

        $pdf = Pdf::loadView('pdf.student-attendance-report', compact('class', 'bulan', 'students', 'attendanceData', 'startDate', 'endDate'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('rekap-absensi-siswa-' . $class->nama_kelas . '-' . $bulan . '.pdf');
    }
}
