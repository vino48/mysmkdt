<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Schedule;
use App\Models\AttendanceStructural;
use App\Models\Announcement;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_siswa' => Student::where('status', 'aktif')->count(),
            'total_guru' => User::count(),
            'total_kelas' => ClassRoom::where('is_active', true)->count(),
            'total_mapel' => Subject::where('is_active', true)->count(),
            'total_jadwal' => Schedule::where('is_active', true)->count(),
            'hadir_hari_ini' => AttendanceStructural::whereDate('tanggal', Carbon::today())->count(),
        ];

        $announcements = Announcement::active()->orderByDesc('tanggal_publish')->take(3)->get();

        return view('dashboard', compact('stats', 'announcements'));
    }
}
