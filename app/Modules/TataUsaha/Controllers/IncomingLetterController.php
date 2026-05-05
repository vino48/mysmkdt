<?php

namespace App\Modules\TataUsaha\Controllers;

use App\Http\Controllers\Controller;
use App\Models\IncomingLetter;
use App\Models\LetterDisposition;
use App\Models\LetterAgenda;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IncomingLetterController extends Controller
{
    public function index(Request $request)
    {
        $query = IncomingLetter::with(['penerima', 'dispositions.kepadaUser']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nomor_surat_masuk', 'like', '%' . $request->search . '%')
                  ->orWhere('perihal', 'like', '%' . $request->search . '%')
                  ->orWhere('asal_surat', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) $query->where('status', $request->status);

        $letters = $query->orderByDesc('tanggal_diterima')->paginate(20);
        return view('tu.surat-masuk.index', compact('letters'));
    }

    public function create()
    {
        return view('tu.surat-masuk.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat_masuk' => 'required',
            'asal_surat' => 'required',
            'tanggal_surat' => 'required|date',
            'tanggal_diterima' => 'required|date',
            'perihal' => 'required',
            'sifat' => 'required|in:biasa,segera,rahasia',
            'lampiran' => 'nullable',
            'file_scan' => 'nullable|file|mimes:pdf|max:10240',
            'catatan' => 'nullable',
        ]);

        if ($request->hasFile('file_scan')) {
            $validated['file_scan'] = $request->file('file_scan')->store('surat-masuk', 'public');
        }

        // Auto nomor agenda
        $lastAgenda = IncomingLetter::whereYear('tanggal_diterima', now()->year)->count() + 1;
        $validated['nomor_agenda'] = 'M-' . str_pad($lastAgenda, 4, '0', STR_PAD_LEFT) . '/' . now()->year;
        $validated['diterima_oleh'] = auth()->id();

        $letter = IncomingLetter::create($validated);

        // Auto agenda entry
        LetterAgenda::create([
            'jenis' => 'masuk',
            'nomor_agenda' => $validated['nomor_agenda'],
            'tanggal' => $validated['tanggal_diterima'],
            'nomor_surat' => $validated['nomor_surat_masuk'],
            'asal_tujuan' => $validated['asal_surat'],
            'perihal' => $validated['perihal'],
            'incoming_letter_id' => $letter->id,
            'recorded_by' => auth()->id(),
        ]);

        return redirect()->route('tu.surat-masuk.index')->with('success', 'Surat masuk berhasil dicatat. Agenda: ' . $validated['nomor_agenda']);
    }

    public function show(IncomingLetter $suratMasuk)
    {
        $suratMasuk->load(['penerima', 'dispositions.dariUser', 'dispositions.kepadaUser']);
        $pejabat = User::orderBy('nama_lengkap')->get();
        return view('tu.surat-masuk.show', compact('suratMasuk', 'pejabat'));
    }

    public function disposisi(Request $request, IncomingLetter $suratMasuk)
    {
        $request->validate([
            'kepada_user_id' => 'required|exists:users,id',
            'instruksi' => 'required',
            'prioritas' => 'required|in:biasa,penting,segera',
        ]);

        LetterDisposition::create([
            'incoming_letter_id' => $suratMasuk->id,
            'dari_user_id' => auth()->id(),
            'kepada_user_id' => $request->kepada_user_id,
            'instruksi' => $request->instruksi,
            'prioritas' => $request->prioritas,
        ]);

        $suratMasuk->update(['status' => 'didisposisi']);

        return back()->with('success', 'Disposisi berhasil dikirim.');
    }

    public function destroy(IncomingLetter $suratMasuk)
    {
        if ($suratMasuk->file_scan) Storage::disk('public')->delete($suratMasuk->file_scan);
        $suratMasuk->delete();
        return back()->with('success', 'Surat masuk berhasil dihapus.');
    }
}

