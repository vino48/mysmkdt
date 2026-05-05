<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SharedRoom;
use Illuminate\Http\Request;

class SharedRoomController extends Controller
{
    public function index()
    {
        $rooms = SharedRoom::orderBy('nama_ruang')->get();
        return view('akademik.shared-rooms.index', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:100',
            'kode_ruang' => 'nullable|string|max:20|unique:shared_rooms,kode_ruang',
            'tipe_ruang' => 'nullable|string|max:50',
            'kapasitas' => 'nullable|integer|min:1',
            'fasilitas' => 'nullable|string',
            'is_shared' => 'boolean',
            'catatan' => 'nullable|string',
        ]);

        $validated['is_shared'] = $request->boolean('is_shared', true);

        SharedRoom::create($validated);

        return back()->with('success', 'Ruang berhasil ditambahkan.');
    }

    public function update(Request $request, SharedRoom $sharedRoom)
    {
        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:100',
            'kode_ruang' => 'nullable|string|max:20|unique:shared_rooms,kode_ruang,' . $sharedRoom->id,
            'tipe_ruang' => 'nullable|string|max:50',
            'kapasitas' => 'nullable|integer|min:1',
            'fasilitas' => 'nullable|string',
            'is_shared' => 'boolean',
            'catatan' => 'nullable|string',
        ]);

        $validated['is_shared'] = $request->boolean('is_shared', true);

        $sharedRoom->update($validated);

        return back()->with('success', 'Ruang berhasil diperbarui.');
    }

    public function destroy(SharedRoom $sharedRoom)
    {
        $sharedRoom->delete();
        return back()->with('success', 'Ruang berhasil dihapus.');
    }
}
