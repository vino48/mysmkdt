<?php

namespace App\Modules\TataUsaha\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Letter;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LetterController extends Controller
{
    public function index(Request $request)
    {
        $query = Letter::with(['student.classRoom', 'issuer']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor_surat', 'like', '%' . $request->search . '%')
                  ->orWhereHas('student', fn($sq) => $sq->where('nama_lengkap', 'like', '%' . $request->search . '%'));
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $letters = $query->orderByDesc('tanggal_terbit')->paginate(20);
        return view('letters.index', compact('letters'));
    }

    public function create()
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('letters.form', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:keterangan_aktif,keterangan_lulus,izin,pindah',
            'student_id' => 'required|exists:students,id',
            'keperluan' => 'nullable',
            'keterangan' => 'nullable',
        ]);

        $validated['nomor_surat'] = Letter::generateNomor($validated['jenis']);
        $validated['issued_by'] = auth()->id();
        $validated['tanggal_terbit'] = now();

        $letter = Letter::create($validated);
        return redirect()->route('letters.index')->with('success', 'Surat berhasil dibuat: ' . $letter->nomor_surat);
    }

    public function print(Letter $letter)
    {
        $letter->load('student.classRoom.competencySkill');
        $pdf = Pdf::loadView('pdf.letter', compact('letter'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('surat-' . $letter->nomor_surat . '.pdf');
    }

    public function destroy(Letter $letter)
    {
        $letter->delete();
        return redirect()->route('letters.index')->with('success', 'Surat berhasil dihapus.');
    }
}

