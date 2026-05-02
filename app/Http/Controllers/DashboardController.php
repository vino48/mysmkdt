<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\AttendanceStructural;
use App\Models\StudentAttendance;
use App\Models\Payment;
use App\Models\CounselingRecord;
use App\Models\Announcement;
use App\Models\AcademicYear;
use App\Models\StudentViolation;
use App\Models\StudentAchievement;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_siswa' => Student::where('status', 'aktif')->count(),
            'total_guru' => User::count(),
            'total_kelas' => ClassRoom::where('is_active', true)->count(),
            'total_mapel' => Subject::where('is_active', true)->count(),
            'total_jadwal' => Schedule::where('is_active', true)->count(),
            'hadir_hari_ini' => AttendanceStructural::whereDate('tanggal', Carbon::today())->count(),
        ];

        $announcements = Announcement::active()->orderByDesc('tanggal_publish')->take(3)->get();

        // Jadwal hari ini untuk guru
        $todaySchedules = collect();
        $hariIni = Carbon::now()->locale('id')->isoFormat('dddd'); // Senin, Selasa, dll
        // Map hari Indonesia
        $hariMap = ['Senin' => 'Senin', 'Selasa' => 'Selasa', 'Rabu' => 'Rabu', 'Kamis' => 'Kamis', 'Jumat' => 'Jumat', 'Sabtu' => 'Sabtu', 'Minggu' => 'Ahad'];
        $hari = $hariMap[$hariIni] ?? $hariIni;

        $academicYear = AcademicYear::where('is_active', true)->first();
        if ($academicYear) {
            $todaySchedules = Schedule::with(['subject', 'classRoom'])
                ->where('teacher_id', $user->id)
                ->where('academic_year_id', $academicYear->id)
                ->where('hari', $hari)
                ->where('is_active', true)
                ->orderBy('jam_ke')
                ->get();
        }

        // Recent violations & achievements (for admin/kepsek/waka)
        $recentViolations = collect();
        $recentAchievements = collect();
        if ($user->hasAnyRole(['super_admin', 'kepala_sekolah', 'waka_kurikulum', 'guru_bk'])) {
            $recentViolations = StudentViolation::with('student')
                ->orderByDesc('tanggal')->take(5)->get();
            $recentAchievements = StudentAchievement::with('student')
                ->orderByDesc('tanggal')->take(5)->get();
        }

        // Additional widgets for admin/kepsek/waka
        $additionalStats = [];
        if ($user->hasAnyRole(['super_admin', 'kepala_sekolah', 'waka_kurikulum', 'tata_usaha'])) {
            $additionalStats = [
                'siswa_hadir_hari_ini' => StudentAttendance::whereDate('tanggal', Carbon::today())
                    ->where('status', 'hadir')->count(),
                'siswa_alpha_hari_ini' => StudentAttendance::whereDate('tanggal', Carbon::today())
                    ->where('status', 'alpha')->count(),
                'pembayaran_pending' => Payment::where('status', 'pending')->count(),
                'bk_open_cases' => CounselingRecord::where('status', 'open')->count(),
            ];
        }

        // Chart data: absensi 7 hari terakhir
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartData[] = [
                'tanggal' => $date->format('d/m'),
                'hadir' => StudentAttendance::whereDate('tanggal', $date)->where('status', 'hadir')->count(),
                'alpha' => StudentAttendance::whereDate('tanggal', $date)->where('status', 'alpha')->count(),
            ];
        }

        return view('dashboard', compact('stats', 'announcements', 'todaySchedules', 'recentViolations', 'recentAchievements', 'additionalStats', 'chartData'));
    }
}
