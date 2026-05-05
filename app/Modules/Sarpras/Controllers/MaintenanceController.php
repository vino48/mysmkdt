<?php

namespace App\Modules\Sarpras\Controllers;

use App\Http\Controllers\Controller;

use App\Models\AssetMaintenance;
use App\Models\Asset;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetMaintenance::with(['asset', 'reporter']);

        if ($request->filled('search')) {
            $query->whereHas('asset', fn($q) => $q->where('nama_aset', 'like', '%' . $request->search . '%'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $maintenances = $query->orderByDesc('tanggal_lapor')->paginate(20);

        $summary = [
            'pending' => AssetMaintenance::where('status', 'pending')->count(),
            'proses' => AssetMaintenance::where('status', 'proses')->count(),
            'selesai_bulan_ini' => AssetMaintenance::where('status', 'selesai')
                ->whereMonth('tanggal_selesai', now()->month)->count(),
            'total_biaya_bulan' => AssetMaintenance::where('status', 'selesai')
                ->whereMonth('tanggal_selesai', now()->month)->sum('biaya'),
        ];

        return view('sarpras.maintenance.index', compact('maintenances', 'summary'));
    }

    public function create()
    {
        $assets = Asset::orderBy('nama_aset')->get();
        return view('sarpras.maintenance.form', compact('assets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'tanggal_lapor' => 'required|date',
            'jenis' => 'required|in:perbaikan,perawatan,penggantian',
            'deskripsi_kerusakan' => 'required',
            'vendor' => 'nullable|max:100',
        ]);

        $validated['reported_by'] = auth()->id();
        $validated['status'] = 'pending';

        AssetMaintenance::create($validated);

        // Update asset status
        Asset::find($validated['asset_id'])->update(['status' => 'maintenance']);

        return redirect()->route('maintenance.index')->with('success', 'Laporan maintenance berhasil dibuat.');
    }

    public function updateStatus(Request $request, AssetMaintenance $maintenance)
    {
        $request->validate([
            'status' => 'required|in:pending,proses,selesai,batal',
            'tindakan' => 'nullable',
            'biaya' => 'nullable|numeric|min:0',
        ]);

        $data = ['status' => $request->status];
        if ($request->filled('tindakan')) $data['tindakan'] = $request->tindakan;
        if ($request->filled('biaya')) $data['biaya'] = $request->biaya;

        if ($request->status === 'selesai') {
            $data['tanggal_selesai'] = now();
            $maintenance->asset->update(['status' => 'tersedia', 'kondisi' => 'baik']);
        }
        if ($request->status === 'batal') {
            $maintenance->asset->update(['status' => 'tersedia']);
        }

        $maintenance->update($data);
        return back()->with('success', 'Status maintenance berhasil diperbarui.');
    }

    public function destroy(AssetMaintenance $maintenance)
    {
        if ($maintenance->status !== 'selesai') {
            $maintenance->asset->update(['status' => 'tersedia']);
        }
        $maintenance->delete();
        return back()->with('success', 'Data maintenance berhasil dihapus.');
    }
}

