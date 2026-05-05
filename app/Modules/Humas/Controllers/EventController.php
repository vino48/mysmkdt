<?php

namespace App\Modules\Humas\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with('creator');

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $events = $query->orderByDesc('tanggal_mulai')->paginate(15);

        $summary = [
            'total' => Event::count(),
            'berlangsung' => Event::where('status', 'berlangsung')->count(),
            'selesai' => Event::where('status', 'selesai')->count(),
            'total_anggaran' => Event::whereIn('status', ['disetujui', 'berlangsung', 'selesai'])->sum('anggaran'),
        ];

        return view('humas.events.index', compact('events', 'summary'));
    }

    public function create()
    {
        return view('humas.events.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'nullable',
            'kategori' => 'required|in:akademik,kesiswaan,keagamaan,olahraga,seni,lainnya',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|max:255',
            'penyelenggara' => 'nullable|max:255',
            'peserta_target' => 'nullable|integer|min:0',
            'anggaran' => 'nullable|numeric|min:0',
        ]);

        $validated['created_by'] = auth()->id();
        Event::create($validated);
        return redirect()->route('events.index')->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        return view('humas.events.form', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'nullable',
            'kategori' => 'required|in:akademik,kesiswaan,keagamaan,olahraga,seni,lainnya',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|max:255',
            'penyelenggara' => 'nullable|max:255',
            'peserta_target' => 'nullable|integer|min:0',
            'anggaran' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:draft,disetujui,berlangsung,selesai,batal',
        ]);

        $event->update($validated);
        return redirect()->route('events.index')->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Event berhasil dihapus.');
    }
}

