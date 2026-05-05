<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\TuSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KartuPelajarController extends Controller
{
    /**
     * Halaman generate kartu pelajar
     */
    public function index(Request $request)
    {
        $classes = ClassRoom::where('is_active', true)
            ->with('competencySkill')
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        $selectedClass = $request->get('class_id');
        $students = collect();

        if ($selectedClass) {
            $students = Student::where('class_id', $selectedClass)
                ->where('status', 'aktif')
                ->with('classRoom.competencySkill')
                ->orderBy('nama_lengkap')
                ->get();
        }

        return view('kartu-pelajar.index', compact('classes', 'students', 'selectedClass'));
    }

    /**
     * Cetak kartu pelajar per siswa
     */
    public function cetakSiswa(Student $student)
    {
        $student->load('classRoom.competencySkill');
        $kop = TuSetting::getGroup('kop');

        $pdf = Pdf::loadView('pdf.kartu-pelajar', [
            'students' => collect([$student]),
            'kop' => $kop,
        ]);
        $pdf->setPaper([0, 0, 243, 153], 'landscape'); // ID card size ~85.6mm x 54mm
        return $pdf->download('kartu-pelajar-' . $student->nis . '.pdf');
    }

    /**
     * Cetak kartu pelajar per kelas (batch)
     */
    public function cetakKelas(Request $request)
    {
        $request->validate(['class_id' => 'required|exists:classes,id']);

        $kelas = ClassRoom::with('competencySkill')->findOrFail($request->class_id);
        $students = Student::where('class_id', $kelas->id)
            ->where('status', 'aktif')
            ->with('classRoom.competencySkill')
            ->orderBy('nama_lengkap')
            ->get();
        $kop = TuSetting::getGroup('kop');

        $pdf = Pdf::loadView('pdf.kartu-pelajar', compact('students', 'kop'));
        $pdf->setPaper('A4', 'portrait'); // Multiple cards per page
        return $pdf->download('kartu-pelajar-kelas-' . $kelas->nama_kelas . '.pdf');
    }
}

