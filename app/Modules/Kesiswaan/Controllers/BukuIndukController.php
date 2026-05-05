<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\AcademicYear;
use App\Models\TuSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BukuIndukController extends Controller
{
    /**
     * Halaman utama Buku Induk — daftar siswa per kelas
     */
    public function index(Request $request)
    {
        $classes = ClassRoom::where('is_active', true)
            ->with('competencySkill')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $selectedClass = $request->get('class_id');
        $search = $request->get('search');

        $query = Student::with(['classRoom.competencySkill'])
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap');

        if ($selectedClass) {
            $query->where('class_id', $selectedClass);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%')
                  ->orWhere('nisn', 'like', '%' . $search . '%');
            });
        }

        $students = $query->paginate(25);

        return view('buku-induk.index', compact('classes', 'students', 'selectedClass', 'search'));
    }

    /**
     * Detail lengkap satu siswa (format buku induk)
     */
    public function show(Student $student)
    {
        $student->load([
            'classRoom.competencySkill',
            'violations' => fn($q) => $q->orderByDesc('tanggal'),
            'achievements' => fn($q) => $q->orderByDesc('tanggal'),
            'attendances' => fn($q) => $q->orderByDesc('tanggal')->take(30),
            'payments' => fn($q) => $q->orderByDesc('created_at')->take(12),
        ]);

        // Hitung rekap kehadiran
        $rekapAbsensi = [
            'hadir' => $student->attendances->where('status', 'hadir')->count(),
            'sakit' => $student->attendances->where('status', 'sakit')->count(),
            'izin' => $student->attendances->where('status', 'izin')->count(),
            'alpha' => $student->attendances->where('status', 'alpha')->count(),
        ];

        return view('buku-induk.show', compact('student', 'rekapAbsensi'));
    }

    /**
     * Cetak Buku Induk per siswa (PDF)
     */
    public function cetakSiswa(Student $student)
    {
        $student->load(['classRoom.competencySkill', 'violations', 'achievements']);
        $kop = TuSetting::getGroup('kop');

        $pdf = Pdf::loadView('pdf.buku-induk-siswa', compact('student', 'kop'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('buku-induk-' . $student->nis . '.pdf');
    }

    /**
     * Cetak Buku Induk per kelas (PDF)
     */
    public function cetakKelas(Request $request)
    {
        $request->validate(['class_id' => 'required|exists:classes,id']);

        $kelas = ClassRoom::with('competencySkill')->findOrFail($request->class_id);
        $students = Student::where('class_id', $kelas->id)
            ->where('status', 'aktif')
            ->orderBy('nama_lengkap')
            ->get();
        $kop = TuSetting::getGroup('kop');

        $pdf = Pdf::loadView('pdf.buku-induk-kelas', compact('kelas', 'students', 'kop'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('buku-induk-kelas-' . $kelas->nama_kelas . '.pdf');
    }
}

