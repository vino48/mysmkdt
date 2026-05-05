<?php

namespace App\Modules\Sarpras\Controllers;

use App\Http\Controllers\Controller;

use App\Models\AssetLoan;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetLoanController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetLoan::with(['asset', 'borrower']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('asset', fn($a) => $a->where('nama_aset', 'like', '%' . $request->search . '%'))
                  ->orWhereHas('borrower', fn($b) => $b->where('nama_lengkap', 'like', '%' . $request->search . '%'));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->orderByDesc('tanggal_pinjam')->paginate(20);

        $summary = [
            'dipinjam' => AssetLoan::where('status', 'dipinjam')->count(),
            'terlambat' => AssetLoan::where('status', 'dipinjam')
                ->where('tanggal_kembali_rencana', '<', now())->count(),
            'dikembalikan' => AssetLoan::where('status', 'dikembalikan')->count(),
        ];

        return view('sarpras.loans.index', compact('loans', 'summary'));
    }

    public function create()
    {
        $assets = Asset::where('status', 'tersedia')->where('kondisi', 'baik')->orderBy('nama_aset')->get();
        return view('sarpras.loans.form', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'required|max:255',
            'catatan' => 'nullable',
        ]);

        $validated['borrower_id'] = auth()->id();
        $validated['status'] = 'dipinjam';

        AssetLoan::create($validated);

        // Update asset status
        $asset = Asset::find($validated['asset_id']);
        $asset->update(['status' => 'dipinjam']);

        return redirect()->route('asset-loans.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function returnAsset(AssetLoan $loan)
    {
        $loan->update([
            'status' => 'dikembalikan',
            'tanggal_kembali_aktual' => now(),
        ]);

        // Check if asset has other active loans
        $activeLoans = AssetLoan::where('asset_id', $loan->asset_id)
            ->where('status', 'dipinjam')->count();

        if ($activeLoans === 0) {
            $loan->asset->update(['status' => 'tersedia']);
        }

        return back()->with('success', 'Aset berhasil dikembalikan.');
    }

    public function destroy(AssetLoan $loan)
    {
        if ($loan->status === 'dipinjam') {
            $loan->asset->update(['status' => 'tersedia']);
        }
        $loan->delete();
        return back()->with('success', 'Data peminjaman berhasil dihapus.');
    }
}

