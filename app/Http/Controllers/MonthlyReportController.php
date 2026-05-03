<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\StudentBill;
use App\Models\Achievement;
use App\Models\HomeroomNote;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class MonthlyReportController extends Controller
{
    public function index()
    {
        return view('monthly-reports.index');
    }
    
    /**
     * Generate Laporan Bulanan Akademik
     */
    public function generateAkademik(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
        $data = [
            'bulan' => Carbon::create($year, $month, 1)->format('F Y'),
            'tahun_ajaran' => $activeYear->nama_tahun_ajaran,
            'generated_at' => Carbon::now()->format('d F Y H:i'),
            
            // Kehadiran
            'total_kehadiran' => Attendance::whereBetween('tanggal', [$startDate, $endDate])->count(),
            'hadir' => Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'hadir')->count(),
            'izin' => Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'izin')->count(),
            'sakit' => Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'sakit')->count(),
            'alpha' => Attendance::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'alpha')->count(),
            
            // Prestasi
            'total_prestasi' => Achievement::whereBetween('tanggal', [$startDate, $endDate])->count(),
            'prestasi_list' => Achievement::with(['student'])
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->orderBy('tanggal', 'desc')
                ->get(),
            
            // Catatan Wali Kelas
            'total_catatan' => HomeroomNote::whereBetween('tanggal', [$startDate, $endDate])->count(),
            'catatan_prioritas_tinggi' => HomeroomNote::whereBetween('tanggal', [$startDate, $endDate])
                ->where('prioritas', 'tinggi')
                ->count(),
            
            // Jurnal Mengajar
            'total_jurnal' => DB::table('teaching_journals')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->count(),
        ];
        
        // Calculate percentage
        $totalAttendance = $data['hadir'] + $data['izin'] + $data['sakit'] + $data['alpha'];
        $data['persentase_kehadiran'] = $totalAttendance > 0 ? round($data['hadir'] / $totalAttendance * 100, 1) : 0;
        
        $pdf = Pdf::loadView('monthly-reports.akademik-pdf', $data);
        return $pdf->download('laporan_akademik_' . $month . '_' . $year . '.pdf');
    }
    
    /**
     * Generate Laporan Bulanan Keuangan
     */
    public function generateKeuangan(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);
        
        $data = [
            'bulan' => Carbon::create($year, $month, 1)->format('F Y'),
            'generated_at' => Carbon::now()->format('d F Y H:i'),
            
            // SPP
            'total_tagihan_spp' => StudentBill::where('bulan', $month)->where('tahun', $year)->count(),
            'spp_lunas' => StudentBill::where('bulan', $month)->where('tahun', $year)->where('status', 'lunas')->count(),
            'spp_belum_bayar' => StudentBill::where('bulan', $month)->where('tahun', $year)->where('status', 'belum_bayar')->count(),
            'spp_terlambat' => StudentBill::where('bulan', $month)->where('tahun', $year)->where('status', 'terlambat')->count(),
            
            'total_pemasukan_spp' => StudentBill::where('bulan', $month)->where('tahun', $year)->where('status', 'lunas')->sum('jumlah'),
            'total_piutang' => StudentBill::where('bulan', $month)->where('tahun', $year)->whereIn('status', ['belum_bayar', 'terlambat'])->sum('jumlah'),
            
            // BOS
            'total_bos' => DB::table('bos_funds')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->sum('jumlah'),
            
            // Pengeluaran
            'total_pengeluaran' => DB::table('bku_transactions')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah'),
            
            // Pengeluaran per Kategori
            'pengeluaran_per_kategori' => DB::table('bku_transactions')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->where('jenis', 'pengeluaran')
                ->select('kategori', DB::raw('sum(jumlah) as total'))
                ->groupBy('kategori')
                ->get(),
            
            // Gaji
            'total_gaji' => DB::table('payrolls')
                ->where('bulan', $month)
                ->where('tahun', $year)
                ->sum('total_gaji'),
        ];
        
        // Calculate totals
        $data['total_pemasukan'] = $data['total_pemasukan_spp'] + $data['total_bos'];
        $data['saldo'] = $data['total_pemasukan'] - $data['total_pengeluaran'];
        $data['persentase_lunas'] = $data['total_tagihan_spp'] > 0 ? round($data['spp_lunas'] / $data['total_tagihan_spp'] * 100, 1) : 0;
        
        $pdf = Pdf::loadView('monthly-reports.keuangan-pdf', $data);
        return $pdf->download('laporan_keuangan_' . $month . '_' . $year . '.pdf');
    }
    
    /**
     * Generate Laporan Bulanan Kepegawaian
     */
    public function generateKepegawaian(Request $request)
    {
        $month = $request->input('month', Carbon::now()->month);
        $year = $request->input('year', Carbon::now()->year);
        
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
        $data = [
            'bulan' => Carbon::create($year, $month, 1)->format('F Y'),
            'generated_at' => Carbon::now()->format('d F Y H:i'),
            
            // Total PTK
            'total_guru' => Teacher::where('status', 'aktif')->count(),
            'total_tendik' => DB::table('users')->where('role', 'tata_usaha')->count(),
            
            // Status Kepegawaian
            'guru_pns' => Teacher::where('status', 'aktif')->where('status_kepegawaian', 'PNS')->count(),
            'guru_honorer' => Teacher::where('status', 'aktif')->where('status_kepegawaian', 'Honorer')->count(),
            'guru_kontrak' => Teacher::where('status', 'aktif')->where('status_kepegawaian', 'Kontrak')->count(),
            
            // Kualifikasi
            'guru_s2' => Teacher::where('status', 'aktif')->where('pendidikan_terakhir', 'S2')->count(),
            'guru_s1' => Teacher::where('status', 'aktif')->where('pendidikan_terakhir', 'S1')->count(),
            'guru_d4' => Teacher::where('status', 'aktif')->where('pendidikan_terakhir', 'D4')->count(),
            
            // Kehadiran Guru
            'total_kehadiran_guru' => DB::table('attendance_teachings')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->count(),
            
            'guru_hadir' => DB::table('attendance_teachings')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->where('status', 'hadir')
                ->count(),
            
            // Gaji
            'total_gaji_dibayar' => DB::table('payrolls')
                ->where('bulan', $month)
                ->where('tahun', $year)
                ->sum('total_gaji'),
            
            'guru_list' => Teacher::where('status', 'aktif')
                ->select('nama_lengkap', 'nip', 'status_kepegawaian', 'pendidikan_terakhir')
                ->get(),
        ];
        
        $totalKehadiranGuru = $data['total_kehadiran_guru'];
        $data['persentase_kehadiran_guru'] = $totalKehadiranGuru > 0 ? round($data['guru_hadir'] / $totalKehadiranGuru * 100, 1) : 0;
        
        $pdf = Pdf::loadView('monthly-reports.kepegawaian-pdf', $data);
        return $pdf->download('laporan_kepegawaian_' . $month . '_' . $year . '.pdf');
    }
}
