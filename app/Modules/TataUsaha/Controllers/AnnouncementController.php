<?php

namespace App\Modules\TataUsaha\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::with('author');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        $announcements = $query->orderByDesc('tanggal_publish')->paginate(15);

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'konten' => 'required',
            'kategori' => 'required|in:umum,akademik,keuangan,kegiatan',
            'prioritas' => 'required|in:normal,penting,urgent',
            'tanggal_publish' => 'required|date',
            'tanggal_expired' => 'nullable|date|after:tanggal_publish',
        ]);

        $validated['author_id'] = auth()->id();

        Announcement::create($validated);
        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'konten' => 'required',
            'kategori' => 'required|in:umum,akademik,keuangan,kegiatan',
            'prioritas' => 'required|in:normal,penting,urgent',
            'tanggal_publish' => 'required|date',
            'tanggal_expired' => 'nullable|date|after:tanggal_publish',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $announcement->update($validated);

        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('announcements.index')->with('success', 'Pengumuman berhasil dihapus.');
    }
}

