<?php

namespace App\Modules\Sarpras\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Procurement;
use Illuminate\Http\Request;

class ProcurementController extends Controller
{
    public function index(Request $request)
    {
        $query = Procurement::with(['requester', 'approver']);

        if ($request->filled('search')) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        $procurements = $query->orderByDesc('tanggal_pengajuan')->paginate(20);

        $summary = [
            'diajukan' => Procurement::where('status', 'diajukan')->count(),
            'disetujui' => Procurement::where('status', 'disetujui')->count(),
            'proses' => Procurement::where('status', 'proses_beli')->count(),
            'total_estimasi' => Procurement::whereIn('status', ['diajukan', 'disetujui', 'proses_beli'])->sum('estimasi_harga'),
        ];

        return view('sarpras.procurement.index', compact('procurements', 'summary'));
    }

    public function create()
    {
        return view('sarpras.procurement.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|max:255',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|max:20',
            'estimasi_harga' => 'required|numeric|min:0',
            'sumber_dana' => 'nullable|max:50',
            'prioritas' => 'required|in:rendah,sedang,tinggi,urgent',
            'alasan' => 'required',
        ]);

        $validated['requested_by'] = auth()->id();
        $validated['tanggal_pengajuan'] = now();
        $validated['nomor_pengajuan'] = 'PRC/' . str_pad(Procurement::count() + 1, 4, '0', STR_PAD_LEFT) . '/' . now()->format('m/Y');

        Procurement::create($validated);
        return redirect()->route('procurement.index')->with('success', 'Pengajuan pengadaan berhasil dibuat.');
    }

    public function approve(Request $request, Procurement $procurement)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak',
            'catatan_approval' => 'nullable',
        ]);

        $procurement->update([
            'status' => $request->status,
            'catatan_approval' => $request->catatan_approval,
            'approved_by' => auth()->id(),
            'tanggal_approval' => now(),
        ]);

        $msg = $request->status === 'disetujui' ? 'Pengajuan disetujui.' : 'Pengajuan ditolak.';
        return back()->with('success', $msg);
    }

    public function updateStatus(Request $request, Procurement $procurement)
    {
        $request->validate([
            'status' => 'required|in:proses_beli,selesai',
            'harga_aktual' => 'nullable|numeric|min:0',
        ]);

        $data = ['status' => $request->status];
        if ($request->filled('harga_aktual')) $data['harga_aktual'] = $request->harga_aktual;
        if ($request->status === 'selesai') $data['tanggal_selesai'] = now();

        $procurement->update($data);
        return back()->with('success', 'Status pengadaan berhasil diperbarui.');
    }

    public function destroy(Procurement $procurement)
    {
        if ($procurement->status !== 'diajukan') {
            return back()->with('error', 'Hanya pengajuan dengan status "diajukan" yang bisa dihapus.');
        }
        $procurement->delete();
        return back()->with('success', 'Pengajuan berhasil dihapus.');
    }
}

