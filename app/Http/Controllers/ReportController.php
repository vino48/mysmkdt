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
use App\Models\StudentViolation;
use App\Models\StudentAchievement;
use App\Models\TeachingJournal;
use App\Models\CounselingRecord;
use App\Models\AcademicYear;
use App\Models\Payment;
use App\Models\LessonPlan;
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

        // Pelanggaran & Prestasi bulan ini
        $violationStats = [
            'total' => StudentViolation::whereMonth('tanggal', $bulanIni->month)->whereYear('tanggal', $bulanIni->year)->count(),
            'total_poin' => StudentViolation::whereMonth('tanggal', $bulanIni->month)->whereYear('tanggal', $bulanIni->year)->sum('poin'),
            'per_kategori' => StudentViolation::whereMonth('tanggal', $bulanIni->month)->whereYear('tanggal', $bulanIni->year)
                ->selectRaw("kategori, count(*) as total")
                ->groupBy('kategori')
                ->pluck('total', 'kategori'),
        ];
        $achievementStats = [
            'total' => StudentAchievement::whereMonth('tanggal', $bulanIni->month)->whereYear('tanggal', $bulanIni->year)->count(),
            'per_tingkat' => StudentAchievement::whereMonth('tanggal', $bulanIni->month)->whereYear('tanggal', $bulanIni->year)
                ->selectRaw("tingkat, count(*) as total")
                ->groupBy('tingkat')
                ->pluck('total', 'tingkat'),
        ];

        // Pembayaran SPP bulan ini
        $paymentStats = [
            'total_tagihan' => Payment::where('bulan', $bulanIni->format('Y-m'))->sum('nominal'),
            'total_terbayar' => Payment::where('bulan', $bulanIni->format('Y-m'))->sum('jumlah_bayar'),
            'lunas' => Payment::where('bulan', $bulanIni->format('Y-m'))->where('status', 'lunas')->count(),
            'belum' => Payment::where('bulan', $bulanIni->format('Y-m'))->where('status', 'belum_bayar')->count(),
        ];

        // Nilai rata-rata per kelas
        $nilaiPerKelas = ClassRoom::where('is_active', true)
            ->withCount('students')
            ->get()
            ->map(function ($kelas) {
                $avg = StudentScore::whereHas('student', fn($q) => $q->where('class_id', $kelas->id))
                    ->avg('nilai');
                $kelas->rata_rata = round($avg ?? 0, 1);
                return $kelas;
            })
            ->sortByDesc('rata_rata');

        // Top siswa bermasalah (poin tertinggi)
        $topViolators = StudentViolation::selectRaw('student_id, sum(poin) as total_poin, count(*) as total_kasus')
            ->groupBy('student_id')
            ->orderByDesc('total_poin')
            ->take(10)
            ->with('student.classRoom')
            ->get();

        // Top siswa berprestasi
        $topAchievers = StudentAchievement::selectRaw('student_id, count(*) as total_prestasi')
            ->groupBy('student_id')
            ->orderByDesc('total_prestasi')
            ->take(10)
            ->with('student.classRoom')
            ->get();

        // Efektivitas mengajar (jurnal per guru)
        $teachingEffectiveness = User::whereHas('teachingJournals')
            ->withCount(['teachingJournals' => fn($q) => $q->whereMonth('tanggal', $bulanIni->month)->whereYear('tanggal', $bulanIni->year)])
            ->orderByDesc('teaching_journals_count')
            ->take(10)
            ->get();

        // RPP/Modul Ajar status
        $lessonPlanStats = [
            'total' => LessonPlan::count(),
            'draft' => LessonPlan::where('status', 'draft')->count(),
            'final' => LessonPlan::where('status', 'final')->count(),
        ];

        // Pembayaran per kelas
        $paymentPerKelas = ClassRoom::where('is_active', true)
            ->get()
            ->map(function ($kelas) use ($bulanIni) {
                $payments = Payment::whereHas('student', fn($q) => $q->where('class_id', $kelas->id))
                    ->where('bulan', $bulanIni->format('Y-m'));
                $kelas->total_tagihan = $payments->sum('nominal');
                $kelas->total_bayar = $payments->sum('jumlah_bayar');
                $kelas->persen = $kelas->total_tagihan > 0 ? round(($kelas->total_bayar / $kelas->total_tagihan) * 100) : 0;
                return $kelas;
            })
            ->sortByDesc('persen');

        return view('reports.index', compact(
            'stats', 'academicYear', 'bulanIni',
            'staffAttendance', 'studentAttendance',
            'journalCount', 'bkStats', 'siswaPerJurusan',
            'violationStats', 'achievementStats',
            'paymentStats', 'nilaiPerKelas', 'topViolators', 'topAchievers',
            'teachingEffectiveness', 'lessonPlanStats', 'paymentPerKelas'
        ));
    }
}
