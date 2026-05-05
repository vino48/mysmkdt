<?php

namespace App\Modules\Sarpras\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Asset;
use App\Models\AssetCategory;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with('category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_aset', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_aset', 'like', '%' . $request->search . '%')
                  ->orWhere('merk', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assets = $query->orderByDesc('created_at')->paginate(20);
        $categories = AssetCategory::where('is_active', true)->orderBy('nama_kategori')->get();

        // Summary
        $summary = [
            'total' => Asset::count(),
            'baik' => Asset::where('kondisi', 'baik')->count(),
            'rusak' => Asset::whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->count(),
            'dipinjam' => Asset::where('status', 'dipinjam')->count(),
            'total_nilai' => Asset::sum(\DB::raw('harga_perolehan * jumlah')),
        ];

        return view('sarpras.assets.index', compact('assets', 'categories', 'summary'));
    }

    public function create()
    {
        $categories = AssetCategory::where('is_active', true)->orderBy('nama_kategori')->get();
        return view('sarpras.assets.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_aset' => 'required|unique:assets|max:30',
            'nama_aset' => 'required|max:255',
            'category_id' => 'required|exists:asset_categories,id',
            'merk' => 'nullable|max:100',
            'tipe' => 'nullable|max:100',
            'tahun_perolehan' => 'nullable|digits:4',
            'sumber_dana' => 'nullable|max:50',
            'harga_perolehan' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|max:20',
            'lokasi' => 'nullable|max:100',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'keterangan' => 'nullable',
        ]);

        Asset::create($validated);
        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        $categories = AssetCategory::where('is_active', true)->orderBy('nama_kategori')->get();
        return view('sarpras.assets.form', compact('asset', 'categories'));
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'kode_aset' => 'required|max:30|unique:assets,kode_aset,' . $asset->id,
            'nama_aset' => 'required|max:255',
            'category_id' => 'required|exists:asset_categories,id',
            'merk' => 'nullable|max:100',
            'tipe' => 'nullable|max:100',
            'tahun_perolehan' => 'nullable|digits:4',
            'sumber_dana' => 'nullable|max:50',
            'harga_perolehan' => 'required|numeric|min:0',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|max:20',
            'lokasi' => 'nullable|max:100',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat,hilang',
            'status' => 'required|in:tersedia,dipinjam,maintenance,dihapuskan',
            'keterangan' => 'nullable',
        ]);

        $asset->update($validated);
        return redirect()->route('assets.index')->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }

    // Kategori
    public function categories()
    {
        $categories = AssetCategory::withCount('assets')->orderBy('nama_kategori')->get();
        return view('sarpras.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:asset_categories|max:20',
            'nama_kategori' => 'required|max:100',
            'deskripsi' => 'nullable|max:255',
        ]);

        AssetCategory::create($request->only('kode', 'nama_kategori', 'deskripsi'));
        return redirect()->route('assets.categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyCategory(AssetCategory $category)
    {
        if ($category->assets()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki aset.');
        }
        $category->delete();
        return redirect()->route('assets.categories')->with('success', 'Kategori berhasil dihapus.');
    }
}

