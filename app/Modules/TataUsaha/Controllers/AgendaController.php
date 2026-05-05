<?php

namespace App\Modules\TataUsaha\Controllers;

use App\Http\Controllers\Controller;
use App\Models\LetterAgenda;
use App\Models\GuestBook;
use App\Models\MeetingNote;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    // ── Buku Agenda Surat ──
    public function agenda(Request $request)
    {
        $query = LetterAgenda::with(['incomingLetter', 'outgoingLetter']);
        if ($request->filled('jenis')) $query->where('jenis', $request->jenis);
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', substr($request->bulan, 5, 2))
                  ->whereYear('tanggal', substr($request->bulan, 0, 4));
        }
        $entries = $query->orderByDesc('tanggal')->paginate(25);
        return view('tu.agenda.index', compact('entries'));
    }

    // ── Buku Tamu ──
    public function bukuTamu(Request $request)
    {
        $query = GuestBook::with(['menemui', 'recorder']);
        if ($request->filled('search')) {
            $query->where('nama_tamu', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('tanggal')) {
            $query->whereDate('jam_masuk', $request->tanggal);
        }
        $guests = $query->orderByDesc('jam_masuk')->paginate(20);
        return view('tu.buku-tamu.index', compact('guests'));
    }

    public function storeTamu(Request $request)
    {
        $validated = $request->validate([
            'nama_tamu' => 'required',
            'instansi' => 'nullable',
            'no_hp' => 'nullable',
            'keperluan' => 'required',
            'menemui_user_id' => 'nullable|exists:users,id',
            'menemui_nama' => 'nullable',
        ]);

        $validated['jam_masuk'] = now();
        $validated['recorded_by'] = auth()->id();
        GuestBook::create($validated);

        return back()->with('success', 'Tamu berhasil dicatat.');
    }

    public function tamuKeluar(GuestBook $tamu)
    {
        $tamu->update(['jam_keluar' => now()]);
        return back()->with('success', 'Tamu ' . $tamu->nama_tamu . ' telah keluar.');
    }

    // ── Notulen Rapat ──
    public function notulen(Request $request)
    {
        $notes = MeetingNote::with('notulis')->orderByDesc('tanggal')->paginate(15);
        return view('tu.notulen.index', compact('notes'));
    }

    public function createNotulen()
    {
        return view('tu.notulen.form');
    }

    public function storeNotulen(Request $request)
    {
        $validated = $request->validate([
            'judul_rapat' => 'required',
            'tanggal' => 'required|date',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'tempat' => 'nullable',
            'pimpinan_rapat' => 'nullable',
            'agenda' => 'required',
            'pembahasan' => 'nullable',
            'keputusan' => 'nullable',
        ]);

        $validated['notulis_id'] = auth()->id();
        MeetingNote::create($validated);

        return redirect()->route('tu.notulen.index')->with('success', 'Notulen rapat berhasil disimpan.');
    }

    public function destroyNotulen(MeetingNote $notulen)
    {
        $notulen->delete();
        return back()->with('success', 'Notulen berhasil dihapus.');
    }
}

