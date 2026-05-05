<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\BkSession;
use App\Models\BkAppointment;
use App\Models\BkReferral;
use App\Models\BkServicePlan;
use App\Models\CounselingRecord;
use App\Models\StudentViolation;
use App\Models\Student;
use Carbon\Carbon;

class BkDashboardController extends Controller
{
    public function index()
    {
        $bulanIni = Carbon::now();

        $stats = [
            'sesi_bulan_ini' => BkSession::whereMonth('tanggal', $bulanIni->month)->whereYear('tanggal', $bulanIni->year)->count(),
            'appointment_pending' => BkAppointment::where('status', 'pending')->count(),
            'rujukan_aktif' => BkReferral::whereIn('status', ['dirujuk', 'diterima'])->count(),
            'rpl_aktif' => BkServicePlan::where('status', 'aktif')->count(),
            'kasus_open' => CounselingRecord::where('status', 'open')->count(),
            'siswa_monitoring' => StudentViolation::where('status', 'open')->distinct('student_id')->count('student_id'),
        ];

        $recentSessions = BkSession::with(['student', 'counselor'])
            ->orderByDesc('tanggal')->take(5)->get();

        $upcomingAppointments = BkAppointment::with(['student', 'counselor'])
            ->where('status', 'approved')
            ->where('tanggal', '>=', now())
            ->orderBy('tanggal')->orderBy('jam')->take(5)->get();

        $pendingAppointments = BkAppointment::with(['student'])
            ->where('status', 'pending')
            ->orderBy('tanggal')->take(5)->get();

        // Siswa yang perlu perhatian (poin pelanggaran tinggi)
        $siswaPerhatian = StudentViolation::selectRaw('student_id, sum(poin) as total_poin, count(*) as total_kasus')
            ->where('status', 'open')
            ->groupBy('student_id')
            ->orderByDesc('total_poin')
            ->take(5)
            ->with('student.classRoom')
            ->get();

        return view('bk.dashboard', compact('stats', 'recentSessions', 'upcomingAppointments', 'pendingAppointments', 'siswaPerhatian'));
    }
}

