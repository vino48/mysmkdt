<?php

namespace App\Modules\Humas\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Partnership;
use Illuminate\Http\Request;

class PartnershipController extends Controller
{
    public function index(Request $request)
    {
        $query = Partnership::with('creator');

        if ($request->filled('search')) {
            $query->where('nama_mitra', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $partnerships = $query->orderByDesc('tanggal_mulai')->paginate(15);

        $summary = [
            'total' => Partnership::count(),
            'aktif' => Partnership::where('status', 'aktif')->count(),
            'expired' => Partnership::where('status', 'expired')->count(),
            'du_di' => Partnership::where('jenis', 'du_di')->count(),
        ];

        return view('humas.partnerships.index', compact('partnerships', 'summary'));
    }

    public function create()
    {
        return view('humas.partnerships.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_mitra' => 'required|max:255',
            'jenis' => 'required|in:du_di,perguruan_tinggi,pemerintah,ngo,lainnya',
            'bidang_kerjasama' => 'required|max:255',
            'nomor_mou' => 'nullable|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable',
            'pic_mitra' => 'nullable|max:100',
            'kontak_mitra' => 'nullable|max:50',
            'pic_sekolah' => 'nullable|max:100',
        ]);

        $validated['created_by'] = auth()->id();
        Partnership::create($validated);
        return redirect()->route('partnerships.index')->with('success', 'Data kerjasama berhasil ditambahkan.');
    }

    public function edit(Partnership $partnership)
    {
        return view('humas.partnerships.form', compact('partnership'));
    }

    public function update(Request $request, Partnership $partnership)
    {
        $validated = $request->validate([
            'nama_mitra' => 'required|max:255',
            'jenis' => 'required|in:du_di,perguruan_tinggi,pemerintah,ngo,lainnya',
            'bidang_kerjasama' => 'required|max:255',
            'nomor_mou' => 'nullable|max:50',
            'tanggal_mulai' => 'required|date',
            'tanggal_berakhir' => 'nullable|date|after_or_equal:tanggal_mulai',
            'deskripsi' => 'nullable',
            'pic_mitra' => 'nullable|max:100',
            'kontak_mitra' => 'nullable|max:50',
            'pic_sekolah' => 'nullable|max:100',
            'status' => 'nullable|in:aktif,expired,draft',
        ]);

        $partnership->update($validated);
        return redirect()->route('partnerships.index')->with('success', 'Data kerjasama berhasil diperbarui.');
    }

    public function destroy(Partnership $partnership)
    {
        $partnership->delete();
        return redirect()->route('partnerships.index')->with('success', 'Data kerjasama berhasil dihapus.');
    }
}

