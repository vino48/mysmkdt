<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use App\Models\Attendance;
use App\Models\StudentBill;
use App\Models\HomeroomNote;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KepsekDashboardController extends Controller
{
    public function index()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        // Overview Stats
        $stats = [
            'total_siswa' => Student::where('status', 'aktif')->count(),
            'total_guru' => Teacher::where('status', 'aktif')->count(),
            'total_kelas' => ClassRoom::where('academic_year_id', $activeYear->id)->count(),
            'total_rombel' => ClassRoom::where('academic_year_id', $activeYear->id)->count(),
        ];
        
        // Gender Distribution
        $genderStats = Student::where('status', 'aktif')
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->pluck('total', 'jenis_kelamin');
        
        $stats['siswa_laki'] = $genderStats['L'] ?? 0;
        $stats['siswa_perempuan'] = $genderStats['P'] ?? 0;
        
        // Attendance Today
        $today = Carbon::today();
        $attendanceToday = Attendance::whereDate('tanggal', $today)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');
        
        $stats['hadir_hari_ini'] = $attendanceToday['hadir'] ?? 0;
        $stats['izin_hari_ini'] = $attendanceToday['izin'] ?? 0;
        $stats['sakit_hari_ini'] = $attendanceToday['sakit'] ?? 0;
        $stats['alpha_hari_ini'] = $attendanceToday['alpha'] ?? 0;
        
        // Attendance Percentage (Last 30 days)
        $thirtyDaysAgo = Carbon::now()->subDays(30);
        $attendanceStats = Attendance::where('tanggal', '>=', $thirtyDaysAgo)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status');
        
        $totalAttendance = $attendanceStats->sum();
        $stats['persentase_kehadiran'] = $totalAttendance > 0 
            ? round(($attendanceStats['hadir'] ?? 0) / $totalAttendance * 100, 1) 
            : 0;
        
        // Financial Stats (Current Month)
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        
        $billStats = StudentBill::where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->select('status', DB::raw('count(*) as total'), DB::raw('sum(jumlah) as jumlah'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');
        
        $stats['tagihan_lunas'] = $billStats->get('lunas')->total ?? 0;
        $stats['tagihan_belum_bayar'] = $billStats->get('belum_bayar')->total ?? 0;
        $stats['tagihan_terlambat'] = $billStats->get('terlambat')->total ?? 0;
        $stats['total_pemasukan_bulan_ini'] = $billStats->get('lunas')->jumlah ?? 0;
        
        // Recent Achievements (Last 30 days)
        $recentAchievements = Achievement::with(['student', 'academicYear'])
            ->where('tanggal', '>=', $thirtyDaysAgo)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();
        
        // Recent Homeroom Notes (Last 7 days)
        $sevenDaysAgo = Carbon::now()->subDays(7);
        $recentNotes = HomeroomNote::with(['student', 'classRoom', 'teacher'])
            ->where('tanggal', '>=', $sevenDaysAgo)
            ->where('prioritas', 'tinggi')
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();
        
        // Class Distribution by Competency
        $classDistribution = ClassRoom::with('competencySkill')
            ->where('academic_year_id', $activeYear->id)
            ->get()
            ->groupBy('competency_skill_id')
            ->map(function ($classes) {
                return [
                    'jurusan' => $classes->first()->competencySkill->nama_jurusan,
                    'total_kelas' => $classes->count(),
                    'total_siswa' => $classes->sum(function ($class) {
                        return $class->students()->where('status', 'aktif')->count();
                    }),
                ];
            })
            ->values();
        
        // Attendance Chart Data (Last 7 days)
        $attendanceChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayAttendance = Attendance::whereDate('tanggal', $date)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status');
            
            $attendanceChart[] = [
                'tanggal' => $date->format('d M'),
                'hadir' => $dayAttendance['hadir'] ?? 0,
                'izin' => $dayAttendance['izin'] ?? 0,
                'sakit' => $dayAttendance['sakit'] ?? 0,
                'alpha' => $dayAttendance['alpha'] ?? 0,
            ];
        }
        
        return view('kepsek.dashboard', compact(
            'stats',
            'recentAchievements',
            'recentNotes',
            'classDistribution',
            'attendanceChart',
            'activeYear'
        ));
    }
    
    public function attendanceReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth());
        
        $attendanceData = Attendance::whereBetween('tanggal', [$startDate, $endDate])
            ->with(['student', 'classRoom'])
            ->orderBy('tanggal', 'desc')
            ->paginate(50);
        
        return view('kepsek.reports.attendance', compact('attendanceData', 'startDate', 'endDate'));
    }
    
    public function financialReport(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        
        $monthlyData = [];
        for ($month = 1; $month <= 12; $month++) {
            $bills = StudentBill::where('bulan', $month)
                ->where('tahun', $year)
                ->select('status', DB::raw('count(*) as total'), DB::raw('sum(jumlah) as jumlah'))
                ->groupBy('status')
                ->get()
                ->keyBy('status');
            
            $monthlyData[] = [
                'bulan' => Carbon::create($year, $month, 1)->format('F'),
                'lunas' => $bills->get('lunas')->jumlah ?? 0,
                'belum_bayar' => $bills->get('belum_bayar')->jumlah ?? 0,
                'terlambat' => $bills->get('terlambat')->jumlah ?? 0,
                'total' => $bills->sum('jumlah'),
            ];
        }
        
        return view('kepsek.reports.financial', compact('monthlyData', 'year'));
    }
    
    public function achievementReport(Request $request)
    {
        $year = $request->input('year', Carbon::now()->year);
        
        $achievements = Achievement::with(['student', 'academicYear'])
            ->whereYear('tanggal', $year)
            ->orderBy('tanggal', 'desc')
            ->paginate(20);
        
        $achievementStats = Achievement::whereYear('tanggal', $year)
            ->select('tingkat', DB::raw('count(*) as total'))
            ->groupBy('tingkat')
            ->get()
            ->pluck('total', 'tingkat');
        
        return view('kepsek.reports.achievement', compact('achievements', 'achievementStats', 'year'));
    }
}
