<?php

namespace App\Modules\TataUsaha\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TuSetting;
use App\Models\LetterNumberingFormat;
use Illuminate\Http\Request;

class TuSettingController extends Controller
{
    public function index()
    {
        $kop = TuSetting::where('group', 'kop')->get();
        $penomoran = TuSetting::where('group', 'penomoran')->get();
        $formats = LetterNumberingFormat::orderBy('kategori_surat')->get();
        return view('tu.settings.index', compact('kop', 'penomoran', 'formats'));
    }

    public function updateKop(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            TuSetting::where('key', $key)->update(['value' => $value]);
        }
        return back()->with('success', 'KOP Surat berhasil diperbarui.');
    }

    public function updateFormat(Request $request, LetterNumberingFormat $format)
    {
        $format->update($request->only('kode_klasifikasi', 'kode_surat', 'format_nomor'));
        // Update contoh
        $bulanRomawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $instansi = TuSetting::get('kode_instansi', 'SMK-DT');
        $contoh = str_replace(
            ['{no}', '{instansi}', '{kode}', '{kode_surat}', '{bulan}', '{tahun}'],
            ['001', $instansi, $format->kode_klasifikasi, $format->kode_surat, $bulanRomawi[now()->month], now()->year],
            $format->format_nomor
        );
        $format->update(['contoh_nomor' => $contoh]);

        return back()->with('success', 'Format penomoran berhasil diperbarui.');
    }

    public function resetCounter(LetterNumberingFormat $format)
    {
        $format->update(['counter_terakhir' => 0]);
        return back()->with('success', 'Counter nomor surat "' . $format->kategori_surat . '" berhasil direset.');
    }

    // ── Dashboard TU ──
    public function dashboard()
    {
        $stats = [
            'surat_keluar_bulan_ini' => \App\Models\OutgoingLetter::whereMonth('tanggal_surat', now()->month)->count(),
            'surat_masuk_bulan_ini' => \App\Models\IncomingLetter::whereMonth('tanggal_diterima', now()->month)->count(),
            'disposisi_pending' => \App\Models\LetterDisposition::whereIn('status', ['belum_dibaca', 'dibaca'])->count(),
            'tamu_hari_ini' => \App\Models\GuestBook::whereDate('jam_masuk', today())->count(),
            'rapat_bulan_ini' => \App\Models\MeetingNote::whereMonth('tanggal', now()->month)->count(),
        ];

        $recentOutgoing = \App\Models\OutgoingLetter::with('creator')->orderByDesc('created_at')->take(5)->get();
        $recentIncoming = \App\Models\IncomingLetter::with('penerima')->orderByDesc('tanggal_diterima')->take(5)->get();
        $pendingDisposisi = \App\Models\LetterDisposition::with(['incomingLetter', 'kepadaUser'])
            ->whereIn('status', ['belum_dibaca', 'dibaca'])->orderByDesc('created_at')->take(5)->get();

        return view('tu.dashboard', compact('stats', 'recentOutgoing', 'recentIncoming', 'pendingDisposisi'));
    }

    // ── Rekap Arsip ──
    public function rekap(Request $request)
    {
        $bulan = $request->get('bulan', now()->format('Y-m'));
        $startDate = \Carbon\Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $suratKeluar = \App\Models\OutgoingLetter::whereBetween('tanggal_surat', [$startDate, $endDate])
            ->with('creator')->orderBy('nomor_surat')->get();
        $suratMasuk = \App\Models\IncomingLetter::whereBetween('tanggal_diterima', [$startDate, $endDate])
            ->with('penerima')->orderBy('nomor_agenda')->get();
        $tamu = \App\Models\GuestBook::whereBetween('jam_masuk', [$startDate, $endDate])->count();
        $rapat = \App\Models\MeetingNote::whereBetween('tanggal', [$startDate, $endDate])->count();

        return view('tu.rekap.index', compact('bulan', 'suratKeluar', 'suratMasuk', 'tamu', 'rapat'));
    }

    public function rekapPdf(Request $request)
    {
        $bulan = $request->get('bulan', now()->format('Y-m'));
        $startDate = \Carbon\Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $suratKeluar = \App\Models\OutgoingLetter::whereBetween('tanggal_surat', [$startDate, $endDate])->orderBy('nomor_surat')->get();
        $suratMasuk = \App\Models\IncomingLetter::whereBetween('tanggal_diterima', [$startDate, $endDate])->orderBy('nomor_agenda')->get();
        $kop = TuSetting::getGroup('kop');

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.rekap-tu', compact('bulan', 'suratKeluar', 'suratMasuk', 'kop', 'startDate', 'endDate'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('rekap-tu-' . $bulan . '.pdf');
    }
}

