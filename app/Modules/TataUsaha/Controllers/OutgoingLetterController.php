<?php

namespace App\Modules\TataUsaha\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OutgoingLetter;
use App\Models\LetterTemplate;
use App\Models\LetterAgenda;
use App\Models\LetterNumberingFormat;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OutgoingLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = OutgoingLetter::with(['template', 'penandatangan', 'creator']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor_surat', 'like', '%' . $request->search . '%')
                  ->orWhere('perihal', 'like', '%' . $request->search . '%')
                  ->orWhere('tujuan', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('kategori') && $request->kategori) {
            $query->whereHas('template', fn($q) => $q->where('kategori', $request->kategori));
        }

        $letters = $query->orderByDesc('tanggal_surat')->paginate(20);
        return view('tu.surat-keluar.index', compact('letters'));
    }

    public function create()
    {
        $templates = LetterTemplate::where('is_active', true)->orderBy('nama_template')->get();
        $pejabat = User::whereHas('roles', fn($q) => $q->whereIn('name', ['super_admin', 'kepala_sekolah']))->get();
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('tu.surat-keluar.form', compact('templates', 'pejabat', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'template_id' => 'nullable|exists:letter_templates,id',
            'perihal' => 'required',
            'isi_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'tujuan' => 'required',
            'sifat' => 'required|in:biasa,segera,rahasia',
            'lampiran' => 'nullable',
            'penandatangan_id' => 'nullable|exists:users,id',
            'jabatan_penandatangan' => 'nullable',
            'student_id' => 'nullable|exists:students,id',
            'kode_klasifikasi' => 'nullable',
        ]);

        // Auto-generate nomor surat dari format penomoran
        $template = $validated['template_id'] ? LetterTemplate::find($validated['template_id']) : null;
        $kategori = $template?->kategori ?? 'custom';
        $numberingFormat = LetterNumberingFormat::where('kategori_surat', $kategori)->first()
            ?? LetterNumberingFormat::where('kategori_surat', 'custom')->first();

        $validated['nomor_surat'] = $numberingFormat->generateNomor();
        $validated['kode_klasifikasi'] = $numberingFormat->kode_klasifikasi;

        // Generate QR code URL
        $validated['qr_code'] = url('/verify/surat/' . md5($validated['nomor_surat'] . now()->timestamp));
        $validated['created_by'] = auth()->id();

        $letter = OutgoingLetter::create($validated);

        // Auto-create agenda entry
        $agendaCount = LetterAgenda::where('jenis', 'keluar')->whereYear('tanggal', now()->year)->count() + 1;
        LetterAgenda::create([
            'jenis' => 'keluar',
            'nomor_agenda' => 'K-' . str_pad($agendaCount, 4, '0', STR_PAD_LEFT),
            'tanggal' => $validated['tanggal_surat'],
            'nomor_surat' => $validated['nomor_surat'],
            'asal_tujuan' => $validated['tujuan'],
            'perihal' => $validated['perihal'],
            'outgoing_letter_id' => $letter->id,
            'recorded_by' => auth()->id(),
        ]);

        return redirect()->route('tu.surat-keluar.index')->with('success', 'Surat keluar berhasil dibuat. Nomor: ' . $validated['nomor_surat']);
    }

    public function show(OutgoingLetter $suratKeluar)
    {
        $suratKeluar->load(['template', 'penandatangan', 'student', 'creator']);
        return view('tu.surat-keluar.show', compact('suratKeluar'));
    }

    public function print(OutgoingLetter $suratKeluar)
    {
        $suratKeluar->load(['template', 'penandatangan', 'student']);
        $suratKeluar->increment('print_count');
        $suratKeluar->update(['printed_at' => now()]);

        $pdf = Pdf::loadView('pdf.surat-keluar', compact('suratKeluar'));
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('surat-' . $suratKeluar->nomor_surat . '.pdf');
    }

    public function destroy(OutgoingLetter $suratKeluar)
    {
        $suratKeluar->delete();
        return back()->with('success', 'Surat keluar berhasil dihapus.');
    }
}

