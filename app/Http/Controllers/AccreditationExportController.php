<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Asset;
use App\Models\AcademicYear;
use App\Models\Achievement;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AccreditationExportController extends Controller
{
    public function index()
    {
        return view('accreditation.index');
    }
    
    /**
     * Standar 1: Standar Kompetensi Lulusan (SKL)
     */
    public function exportSKL()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        $data = [
            'tahun_ajaran' => $activeYear->nama_tahun_ajaran,
            'total_siswa' => Student::where('status', 'aktif')->count(),
            'total_lulusan' => Student::where('status', 'lulus')->count(),
            
            // Prestasi Akademik
            'prestasi_akademik' => Achievement::where('jenis_prestasi', 'akademik')
                ->whereYear('tanggal', Carbon::now()->year)
                ->count(),
            
            // Prestasi Non-Akademik
            'prestasi_non_akademik' => Achievement::whereIn('jenis_prestasi', ['olahraga', 'seni', 'lainnya'])
                ->whereYear('tanggal', Carbon::now()->year)
                ->count(),
            
            // Tingkat Kelulusan
            'tingkat_kelulusan' => Student::where('status', 'lulus')
                ->whereHas('academicYear', function($q) use ($activeYear) {
                    $q->where('id', $activeYear->id);
                })
                ->count(),
            
            // Prestasi per Tingkat
            'prestasi_internasional' => Achievement::where('tingkat', 'internasional')->whereYear('tanggal', Carbon::now()->year)->count(),
            'prestasi_nasional' => Achievement::where('tingkat', 'nasional')->whereYear('tanggal', Carbon::now()->year)->count(),
            'prestasi_provinsi' => Achievement::where('tingkat', 'provinsi')->whereYear('tanggal', Carbon::now()->year)->count(),
            'prestasi_kabupaten' => Achievement::where('tingkat', 'kabupaten')->whereYear('tanggal', Carbon::now()->year)->count(),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Standar 2: Standar Isi
     */
    public function exportIsi()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        $data = [
            'tahun_ajaran' => $activeYear->nama_tahun_ajaran,
            
            // Kurikulum
            'total_jurusan' => DB::table('competency_skills')->count(),
            'total_mata_pelajaran' => Subject::count(),
            'total_kelas' => ClassRoom::where('academic_year_id', $activeYear->id)->count(),
            
            // Beban Belajar
            'jumlah_jam_per_minggu' => DB::table('schedules')
                ->where('academic_year_id', $activeYear->id)
                ->distinct('subject_id', 'class_id')
                ->count(),
            
            // Kalender Pendidikan
            'minggu_efektif' => 36, // Hardcoded, bisa disesuaikan
            'hari_efektif' => 180,  // Hardcoded
            
            // Mata Pelajaran per Jurusan
            'mapel_per_jurusan' => DB::table('competency_skills')
                ->leftJoin('subjects', 'subjects.competency_skill_id', '=', 'competency_skills.id')
                ->select('competency_skills.nama_jurusan', DB::raw('count(subjects.id) as total_mapel'))
                ->groupBy('competency_skills.id', 'competency_skills.nama_jurusan')
                ->get(),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Standar 3: Standar Proses
     */
    public function exportProses()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        $data = [
            'tahun_ajaran' => $activeYear->nama_tahun_ajaran,
            
            // Perencanaan Pembelajaran
            'total_rpp' => DB::table('lesson_plans')
                ->where('academic_year_id', $activeYear->id)
                ->count(),
            
            'rpp_approved' => DB::table('lesson_plans')
                ->where('academic_year_id', $activeYear->id)
                ->where('status', 'approved')
                ->count(),
            
            // Pelaksanaan Pembelajaran
            'total_jurnal_mengajar' => DB::table('teaching_journals')
                ->where('academic_year_id', $activeYear->id)
                ->count(),
            
            // Penilaian
            'total_penilaian' => DB::table('student_scores')
                ->where('academic_year_id', $activeYear->id)
                ->count(),
            
            // Pengawasan
            'total_monitoring' => DB::table('monitorings')
                ->whereYear('tanggal', Carbon::now()->year)
                ->count(),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Standar 4: Standar Pendidik dan Tenaga Kependidikan
     */
    public function exportPTK()
    {
        $data = [
            'total_guru' => Teacher::where('status', 'aktif')->count(),
            'total_tendik' => DB::table('users')->where('role', 'tata_usaha')->count(),
            
            // Kualifikasi Pendidikan
            'guru_s2' => Teacher::where('status', 'aktif')->where('pendidikan_terakhir', 'S2')->count(),
            'guru_s1' => Teacher::where('status', 'aktif')->where('pendidikan_terakhir', 'S1')->count(),
            'guru_d4' => Teacher::where('status', 'aktif')->where('pendidikan_terakhir', 'D4')->count(),
            'guru_d3' => Teacher::where('status', 'aktif')->where('pendidikan_terakhir', 'D3')->count(),
            
            // Status Kepegawaian
            'guru_pns' => Teacher::where('status', 'aktif')->where('status_kepegawaian', 'PNS')->count(),
            'guru_honorer' => Teacher::where('status', 'aktif')->where('status_kepegawaian', 'Honorer')->count(),
            'guru_kontrak' => Teacher::where('status', 'aktif')->where('status_kepegawaian', 'Kontrak')->count(),
            
            // Sertifikasi
            'guru_sertifikasi' => Teacher::where('status', 'aktif')->whereNotNull('no_sertifikat_pendidik')->count(),
            
            // Rasio Guru-Siswa
            'rasio_guru_siswa' => round(Student::where('status', 'aktif')->count() / Teacher::where('status', 'aktif')->count(), 2),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Standar 5: Standar Sarana dan Prasarana
     */
    public function exportSarpras()
    {
        $data = [
            // Ruang Kelas
            'total_ruang_kelas' => Asset::where('kategori', 'ruang_kelas')->count(),
            'kondisi_baik' => Asset::where('kategori', 'ruang_kelas')->where('kondisi', 'baik')->count(),
            'kondisi_rusak_ringan' => Asset::where('kategori', 'ruang_kelas')->where('kondisi', 'rusak_ringan')->count(),
            'kondisi_rusak_berat' => Asset::where('kategori', 'ruang_kelas')->where('kondisi', 'rusak_berat')->count(),
            
            // Laboratorium
            'total_lab' => Asset::where('kategori', 'laboratorium')->count(),
            
            // Perpustakaan
            'total_buku' => Asset::where('kategori', 'buku')->sum('jumlah'),
            
            // Fasilitas Lainnya
            'total_komputer' => Asset::where('nama_aset', 'LIKE', '%komputer%')->sum('jumlah'),
            'total_proyektor' => Asset::where('nama_aset', 'LIKE', '%proyektor%')->sum('jumlah'),
            
            // Total Aset
            'total_aset' => Asset::count(),
            'nilai_aset' => Asset::sum('nilai_perolehan'),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Standar 6: Standar Pengelolaan
     */
    public function exportPengelolaan()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        $data = [
            'tahun_ajaran' => $activeYear->nama_tahun_ajaran,
            
            // Visi Misi (hardcoded, bisa dari settings)
            'visi' => 'Menjadi SMK Unggul dan Berprestasi',
            'misi' => [
                'Meningkatkan kualitas pembelajaran',
                'Mengembangkan kompetensi siswa',
                'Membangun karakter siswa yang berakhlak mulia',
            ],
            
            // Struktur Organisasi
            'kepala_sekolah' => DB::table('users')->where('role', 'kepala_sekolah')->count(),
            'waka_kurikulum' => DB::table('users')->where('role', 'waka_kurikulum')->count(),
            'waka_kesiswaan' => DB::table('users')->where('role', 'waka_kesiswaan')->count(),
            
            // Program Kerja
            'total_program' => DB::table('events')->whereYear('tanggal', Carbon::now()->year)->count(),
            
            // Kemitraan
            'total_mitra' => DB::table('partnerships')->where('status', 'aktif')->count(),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Standar 7: Standar Pembiayaan
     */
    public function exportPembiayaan()
    {
        $currentYear = Carbon::now()->year;
        
        $data = [
            'tahun' => $currentYear,
            
            // Pemasukan SPP
            'total_pemasukan_spp' => DB::table('student_bills')
                ->where('tahun', $currentYear)
                ->where('status', 'lunas')
                ->sum('jumlah'),
            
            // BOS
            'total_bos' => DB::table('bos_funds')
                ->whereYear('tanggal', $currentYear)
                ->sum('jumlah'),
            
            // Pengeluaran
            'total_pengeluaran' => DB::table('bku_transactions')
                ->whereYear('tanggal', $currentYear)
                ->where('jenis', 'pengeluaran')
                ->sum('jumlah'),
            
            // Pengadaan
            'total_pengadaan' => DB::table('procurements')
                ->whereYear('tanggal', $currentYear)
                ->sum('total_harga'),
            
            // Gaji
            'total_gaji' => DB::table('payrolls')
                ->whereYear('bulan', $currentYear)
                ->sum('total_gaji'),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Standar 8: Standar Penilaian Pendidikan
     */
    public function exportPenilaian()
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        $data = [
            'tahun_ajaran' => $activeYear->nama_tahun_ajaran,
            
            // Penilaian Harian
            'total_penilaian_harian' => DB::table('student_scores')
                ->where('academic_year_id', $activeYear->id)
                ->where('jenis_nilai', 'harian')
                ->count(),
            
            // Penilaian Tengah Semester
            'total_pts' => DB::table('student_scores')
                ->where('academic_year_id', $activeYear->id)
                ->where('jenis_nilai', 'pts')
                ->count(),
            
            // Penilaian Akhir Semester
            'total_pas' => DB::table('student_scores')
                ->where('academic_year_id', $activeYear->id)
                ->where('jenis_nilai', 'pas')
                ->count(),
            
            // Rata-rata Nilai
            'rata_rata_nilai' => DB::table('student_scores')
                ->where('academic_year_id', $activeYear->id)
                ->avg('nilai'),
            
            // Kelulusan
            'tingkat_kelulusan' => Student::where('status', 'lulus')
                ->whereHas('academicYear', function($q) use ($activeYear) {
                    $q->where('id', $activeYear->id);
                })
                ->count(),
        ];
        
        return response()->json($data);
    }
    
    /**
     * Export All Standards (Comprehensive)
     */
    public function exportAll()
    {
        $data = [
            'standar_1_skl' => $this->exportSKL()->getData(),
            'standar_2_isi' => $this->exportIsi()->getData(),
            'standar_3_proses' => $this->exportProses()->getData(),
            'standar_4_ptk' => $this->exportPTK()->getData(),
            'standar_5_sarpras' => $this->exportSarpras()->getData(),
            'standar_6_pengelolaan' => $this->exportPengelolaan()->getData(),
            'standar_7_pembiayaan' => $this->exportPembiayaan()->getData(),
            'standar_8_penilaian' => $this->exportPenilaian()->getData(),
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ];
        
        return response()->json($data);
    }
}
