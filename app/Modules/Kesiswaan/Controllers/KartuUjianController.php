<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\TuSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KartuUjianController extends Controller
{
    public function index(Request $request)
    {
        $classes = ClassRoom::where('is_active', true)
            ->with('competencySkill')
            ->orderBy('tingkat')->orderBy('nama_kelas')->get();

        $selectedClass = $request->get('class_id');
        $jenisUjian = $request->get('jenis_ujian', 'PAS');
        $students = collect();

        if ($selectedClass) {
            $students = Student::where('class_id', $selectedClass)
                ->where('status', 'aktif')
                ->with('classRoom.competencySkill')
                ->orderBy('nama_lengkap')->get();
        }

        return view('kartu-ujian.index', compact('classes', 'students', 'selectedClass', 'jenisUjian'));
    }

    public function cetakKelas(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'jenis_ujian' => 'required',
            'tahun_ajaran' => 'required',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date',
        ]);

        $kelas = ClassRoom::with('competencySkill')->findOrFail($request->class_id);
        $students = Student::where('class_id', $kelas->id)
            ->where('status', 'aktif')
            ->with('classRoom.competencySkill')
            ->orderBy('nama_lengkap')->get();
        $kop = TuSetting::getGroup('kop');

        $pdf = Pdf::loadView('pdf.kartu-ujian', [
            'students' => $students,
            'kelas' => $kelas,
            'kop' => $kop,
            'jenisUjian' => $request->jenis_ujian,
            'tahunAjaran' => $request->tahun_ajaran,
            'tanggalMulai' => $request->tanggal_mulai,
            'tanggalSelesai' => $request->tanggal_selesai,
        ]);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('kartu-ujian-' . $kelas->nama_kelas . '-' . $request->jenis_ujian . '.pdf');
    }
}

