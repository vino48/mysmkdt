<?php

namespace App\Modules\Keuangan\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Rkas;
use App\Models\KasUmum;
use App\Models\SaldoRekening;
use App\Models\TuSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KeuanganController extends Controller
{
    // ── Dashboard Keuangan ──
    public function dashboard()
    {
        $tahun = request('tahun', date('Y') . '/' . (date('Y') + 1));

        $stats = [
            'total_anggaran' => Rkas::where('tahun_anggaran', $tahun)->sum('anggaran'),
            'total_realisasi' => Rkas::where('tahun_anggaran', $tahun)->sum('realisasi'),
            'saldo_kas' => KasUmum::hitungSaldo(),
            'transaksi_bulan_ini' => KasUmum::whereMonth('tanggal', now()->month)->count(),
            'rkas_berjalan' => Rkas::where('status', 'berjalan')->count(),
        ];

        $recentTransaksi = KasUmum::with('recorder')
            ->orderByDesc('tanggal')->take(10)->get();

        $rkasBySumber = Rkas::where('tahun_anggaran', $tahun)
            ->selectRaw('sumber_dana, SUM(anggaran) as total_anggaran, SUM(realisasi) as total_realisasi')
            ->groupBy('sumber_dana')->get();

        return view('keuangan.dashboard', compact('stats', 'recentTransaksi', 'rkasBySumber', 'tahun'));
    }

    // ── RKAS ──
    public function rkasIndex(Request $request)
    {
        $query = Rkas::with('creator');
        if ($request->filled('sumber_dana')) $query->where('sumber_dana', $request->sumber_dana);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_kegiatan', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_rkas', 'like', '%' . $request->search . '%');
            });
        }
        $items = $query->orderByDesc('created_at')->paginate(20);
        return view('keuangan.rkas.index', compact('items'));
    }

    public function rkasCreate()
    {
        return view('keuangan.rkas.form');
    }

    public function rkasStore(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required',
            'program' => 'nullable',
            'komponen' => 'nullable',
            'sub_komponen' => 'nullable',
            'sumber_dana' => 'required',
            'tahun_anggaran' => 'required',
            'semester' => 'required|in:1,2,tahunan',
            'anggaran' => 'required|numeric|min:0',
            'keterangan' => 'nullable',
        ]);

        $count = Rkas::whereYear('created_at', now()->year)->count() + 1;
        $validated['kode_rkas'] = 'RKAS-' . now()->format('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        $validated['sisa'] = $validated['anggaran'];
        $validated['created_by'] = auth()->id();

        Rkas::create($validated);
        return redirect()->route('keuangan.rkas.index')->with('success', 'RKAS berhasil ditambahkan.');
    }

    public function rkasApprove(Rkas $rkas)
    {
        $rkas->update([
            'status' => 'disetujui',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        return back()->with('success', 'RKAS "' . $rkas->nama_kegiatan . '" disetujui.');
    }

    public function rkasDestroy(Rkas $rkas)
    {
        $rkas->delete();
        return back()->with('success', 'RKAS berhasil dihapus.');
    }

    // ── Kas Umum / BKU ──
    public function kasIndex(Request $request)
    {
        $query = KasUmum::with(['rkas', 'recorder']);
        if ($request->filled('jenis')) $query->where('jenis', $request->jenis);
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', substr($request->bulan, 5, 2))
                  ->whereYear('tanggal', substr($request->bulan, 0, 4));
        }
        if ($request->filled('search')) {
            $query->where('uraian', 'like', '%' . $request->search . '%');
        }
        $transaksi = $query->orderByDesc('tanggal')->paginate(25);
        $saldo = KasUmum::hitungSaldo();
        return view('keuangan.kas.index', compact('transaksi', 'saldo'));
    }

    public function kasStore(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'uraian' => 'required',
            'kategori' => 'nullable',
            'sumber_dana' => 'nullable',
            'rkas_id' => 'nullable|exists:rkas,id',
            'jumlah' => 'required|numeric|min:1',
            'no_bukti' => 'nullable',
            'keterangan' => 'nullable',
        ]);

        $validated['kode_transaksi'] = KasUmum::generateKode();
        $validated['recorded_by'] = auth()->id();
        $validated['status'] = 'posted';

        // Hitung saldo running
        $lastSaldo = KasUmum::hitungSaldo();
        $validated['saldo'] = $validated['jenis'] === 'masuk'
            ? $lastSaldo + $validated['jumlah']
            : $lastSaldo - $validated['jumlah'];

        $kas = KasUmum::create($validated);

        // Update realisasi RKAS jika terkait
        if ($kas->rkas_id && $kas->jenis === 'keluar') {
            $kas->rkas->hitungRealisasi();
        }

        return back()->with('success', 'Transaksi berhasil dicatat. Kode: ' . $validated['kode_transaksi']);
    }

    public function kasDestroy(KasUmum $kas)
    {
        $rkas = $kas->rkas;
        $kas->delete();
        if ($rkas) $rkas->hitungRealisasi();
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    // ── Laporan PDF ──
    public function laporanBku(Request $request)
    {
        $bulan = $request->get('bulan', now()->format('Y-m'));
        $startDate = \Carbon\Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $transaksi = KasUmum::whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'posted')
            ->orderBy('tanggal')->get();
        $kop = TuSetting::getGroup('kop');

        $saldoAwal = KasUmum::where('tanggal', '<', $startDate)->where('status', 'posted')
            ->selectRaw('COALESCE(SUM(CASE WHEN jenis = "masuk" THEN jumlah ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN jenis = "keluar" THEN jumlah ELSE 0 END), 0) as saldo')
            ->value('saldo') ?? 0;

        $pdf = Pdf::loadView('pdf.laporan-bku', compact('transaksi', 'kop', 'bulan', 'saldoAwal', 'startDate', 'endDate'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('BKU-' . $bulan . '.pdf');
    }

    public function laporanRkas(Request $request)
    {
        $tahun = $request->get('tahun', date('Y') . '/' . (date('Y') + 1));
        $items = Rkas::where('tahun_anggaran', $tahun)->orderBy('sumber_dana')->orderBy('kode_rkas')->get();
        $kop = TuSetting::getGroup('kop');

        $pdf = Pdf::loadView('pdf.laporan-rkas', compact('items', 'kop', 'tahun'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('RKAS-' . str_replace('/', '-', $tahun) . '.pdf');
    }
}
