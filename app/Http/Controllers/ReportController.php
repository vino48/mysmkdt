<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\AttendanceStructural;
use App\Models\StudentAttendance;
use App\Models\StudentScore;
use App\Models\TeachingJournal;
use App\Models\CounselingRecord;
use App\Models\AcademicYear;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $academicYear = AcademicYear::where('is_active', true)->first();
        $bulanIni = Carbon::now();

        // Statistik Umum
        $stats = [
            'total_siswa' => Student::where('status', 'aktif')->count(),
            'total_guru' => User::count(),
            'total_kelas' => ClassRoom::where('is_active', true)->count(),
            'total_mapel' => Subject::where('is_active', true)->count(),
        ];

        // Absensi Pegawai bulan ini
        $staffAttendance = AttendanceStructural::whereMonth('tanggal', $bulanIni->month)
            ->whereYear('tanggal', $bulanIni->year)
            ->selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        // Absensi Siswa bulan ini
        $studentAttendance = StudentAttendance::whereMonth('tanggal', $bulanIni->month)
            ->whereYear('tanggal', $bulanIni->year)
            ->selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        // Jurnal mengajar bulan ini
        $journalCount = TeachingJournal::whereMonth('tanggal', $bulanIni->month)
            ->whereYear('tanggal', $bulanIni->year)
            ->count();

        // Kasus BK bulan ini
        $bkStats = CounselingRecord::whereMonth('tanggal', $bulanIni->month)
            ->whereYear('tanggal', $bulanIni->year)
            ->selectRaw("status, count(*) as total")
            ->groupBy('status')
            ->pluck('total', 'status');

        // Siswa per jurusan
        $siswaPerJurusan = ClassRoom::with('competencySkill')
            ->withCount(['students' => fn($q) => $q->where('status', 'aktif')])
            ->where('is_active', true)
            ->get()
            ->groupBy(fn($c) => $c->competencySkill->kode_kompetensi ?? 'Lainnya')
            ->map(fn($classes) => $classes->sum('students_count'));

        return view('reports.index', compact(
            'stats', 'academicYear', 'bulanIni',
            'staffAttendance', 'studentAttendance',
            'journalCount', 'bkStats', 'siswaPerJurusan'
        ));
    }
}
