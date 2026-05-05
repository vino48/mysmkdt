<?php

namespace App\Modules\Kepegawaian\Controllers;

use App\Http\Controllers\Controller;

use App\Models\PayrollRecord;
use App\Models\PayrollComponent;
use App\Models\User;
use App\Models\AttendanceStructural;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));

        $query = PayrollRecord::with('user')->where('periode', $periode);

        if ($request->filled('search')) {
            $query->whereHas('user', fn($q) => $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                                                  ->orWhere('nip', 'like', '%' . $request->search . '%'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $records = $query->orderBy('user_id')->get();

        $summary = [
            'total_records' => $records->count(),
            'total_gaji' => $records->sum('gaji_bersih'),
            'draft' => $records->where('status', 'draft')->count(),
            'approved' => $records->where('status', 'approved')->count(),
        ];

        return view('payroll.index', compact('records', 'periode', 'summary'));
    }

    public function generate(Request $request)
    {
        $request->validate(['periode' => 'required']);
        $periode = $request->periode;

        $startDate = Carbon::parse($periode . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $teachers = User::where('status_kepegawaian', 'Aktif')->get();
        $components = PayrollComponent::where('is_active', true)->get();

        // Hitung hari kerja dalam bulan (Senin-Sabtu)
        $hariKerja = 0;
        $current = $startDate->copy();
        while ($current->lte($endDate)) {
            if ($current->dayOfWeek != Carbon::SUNDAY) $hariKerja++;
            $current->addDay();
        }

        $count = 0;
        foreach ($teachers as $teacher) {
            // Hitung kehadiran
            $hariHadir = AttendanceStructural::where('user_id', $teacher->id)
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->whereIn('status', ['hadir', 'terlambat'])
                ->count();

            // ── Beban Jam Mengajar × Tarif Per Jam ──
            $bebanJam = $teacher->beban_jam_mengajar ?? 0;
            $tarifPerJam = $teacher->tarif_per_jam ?? 0;
            $totalHonorMengajar = $bebanJam * $tarifPerJam;

            // Hitung tunjangan & potongan dari komponen
            $tunjangan = [];
            $potongan = [];
            $totalTunjangan = 0;
            $totalPotongan = 0;

            foreach ($components as $comp) {
                if ($comp->jenis == 'tunjangan') {
                    $tunjangan[$comp->nama_komponen] = $comp->nominal_default;
                    $totalTunjangan += $comp->nominal_default;
                } elseif ($comp->jenis == 'potongan') {
                    $potongan[$comp->nama_komponen] = $comp->nominal_default;
                    $totalPotongan += $comp->nominal_default;
                }
            }

            // Gaji Bersih = Honor Mengajar + Total Tunjangan - Total Potongan
            $gajiBersih = $totalHonorMengajar + $totalTunjangan - $totalPotongan;

            PayrollRecord::updateOrCreate(
                ['user_id' => $teacher->id, 'periode' => $periode],
                [
                    'gaji_pokok' => 0, // Tidak pakai gaji pokok, pakai honor mengajar
                    'beban_jam_mengajar' => $bebanJam,
                    'tarif_per_jam' => $tarifPerJam,
                    'total_honor_mengajar' => $totalHonorMengajar,
                    'hari_hadir' => $hariHadir,
                    'hari_kerja' => $hariKerja,
                    'tunjangan' => $tunjangan,
                    'potongan' => $potongan,
                    'total_tunjangan' => $totalTunjangan,
                    'total_potongan' => $totalPotongan,
                    'gaji_bersih' => $gajiBersih,
                    'status' => 'draft',
                ]
            );
            $count++;
        }

        return redirect()->route('payroll.index', ['periode' => $periode])
            ->with('success', "Slip gaji berhasil digenerate untuk {$count} pegawai (Beban Jam × Tarif + Tunjangan - Potongan).");
    }

    public function components()
    {
        $components = PayrollComponent::orderBy('jenis')->orderBy('nama_komponen')->get();
        return view('payroll.components', compact('components'));
    }

    public function storeComponent(Request $request)
    {
        $request->validate([
            'kode_komponen' => 'required|unique:payroll_components|max:20',
            'nama_komponen' => 'required',
            'jenis' => 'required|in:tunjangan,potongan',
            'nominal_default' => 'required|numeric|min:0',
        ]);

        PayrollComponent::create($request->only('kode_komponen', 'nama_komponen', 'jenis', 'nominal_default'));
        return redirect()->route('payroll.components')->with('success', 'Komponen gaji berhasil ditambahkan.');
    }

    public function editComponent(PayrollComponent $component)
    {
        $components = PayrollComponent::orderBy('jenis')->orderBy('nama_komponen')->get();
        return view('payroll.components', compact('components', 'component'));
    }

    public function updateComponent(Request $request, PayrollComponent $component)
    {
        $request->validate([
            'kode_komponen' => 'required|max:20|unique:payroll_components,kode_komponen,' . $component->id,
            'nama_komponen' => 'required',
            'jenis' => 'required|in:tunjangan,potongan',
            'nominal_default' => 'required|numeric|min:0',
        ]);

        $component->update($request->only('kode_komponen', 'nama_komponen', 'jenis', 'nominal_default'));
        return redirect()->route('payroll.components')->with('success', 'Komponen gaji berhasil diperbarui.');
    }

    public function slip(PayrollRecord $record)
    {
        $record->load('user');
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.payroll-slip', compact('record'));
        return $pdf->download('slip-gaji-' . $record->user->nama_lengkap . '-' . $record->periode . '.pdf');
    }

    public function destroyComponent(PayrollComponent $component)
    {
        $component->delete();
        return redirect()->route('payroll.components')->with('success', 'Komponen gaji berhasil dihapus.');
    }

    public function approve(Request $request)
    {
        $request->validate(['periode' => 'required']);
        PayrollRecord::where('periode', $request->periode)->where('status', 'draft')
            ->update(['status' => 'approved', 'tanggal_bayar' => now()]);

        return redirect()->route('payroll.index', ['periode' => $request->periode])
            ->with('success', 'Semua slip gaji berhasil disetujui.');
    }
}

