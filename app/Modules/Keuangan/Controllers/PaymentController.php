<?php

namespace App\Modules\Keuangan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        $paymentTypes = PaymentType::where('is_active', true)->get();

        $query = Payment::with(['student.classRoom', 'paymentType']);

        if ($request->filled('search')) {
            $query->whereHas('student', fn($q) => $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                                                     ->orWhere('nis', 'like', '%' . $request->search . '%'));
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $request->class_id));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $bulan);
        }

        $payments = $query->orderBy('bulan', 'desc')->paginate(25);

        // Summary
        $summary = Payment::where('bulan', $bulan)->selectRaw("
            count(*) as total,
            sum(case when status = 'lunas' then 1 else 0 end) as lunas,
            sum(case when status = 'belum_bayar' then 1 else 0 end) as belum,
            sum(jumlah_bayar) as total_terbayar,
            sum(nominal) as total_tagihan
        ")->first();

        return view('payments.index', compact('payments', 'bulan', 'classes', 'paymentTypes', 'summary'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'payment_type_id' => 'required|exists:payment_types,id',
            'bulan' => 'required',
            'class_id' => 'nullable|exists:classes,id',
        ]);

        $paymentType = PaymentType::findOrFail($request->payment_type_id);
        $query = Student::where('status', 'aktif');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $students = $query->get();
        $count = 0;

        foreach ($students as $student) {
            Payment::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'payment_type_id' => $paymentType->id,
                    'bulan' => $request->bulan,
                ],
                [
                    'nominal' => $paymentType->nominal,
                    'status' => 'belum_bayar',
                ]
            );
            $count++;
        }

        return redirect()->route('payments.index', ['bulan' => $request->bulan])
            ->with('success', "Tagihan berhasil digenerate untuk {$count} siswa.");
    }

    public function pay(Request $request, Payment $payment)
    {
        if ($payment->status === 'lunas') {
            return back()->with('error', 'Pembayaran sudah lunas.');
        }

        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode_bayar' => 'required|in:tunai,transfer',
        ]);

        $jumlahBayar = $payment->jumlah_bayar + $request->jumlah_bayar;
        $status = $jumlahBayar >= $payment->nominal ? 'lunas' : 'sebagian';

        $payment->update([
            'jumlah_bayar' => $jumlahBayar,
            'status' => $status,
            'tanggal_bayar' => now(),
            'metode_bayar' => $request->metode_bayar,
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function types()
    {
        $types = PaymentType::withCount('payments')->get();
        return view('payments.types', compact('types'));
    }

    public function storeType(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:payment_types',
            'nama' => 'required',
            'nominal' => 'required|numeric|min:0',
            'periode' => 'required|in:bulanan,tahunan,sekali',
        ]);

        PaymentType::create($validated);
        return redirect()->route('payments.types')->with('success', 'Jenis pembayaran berhasil ditambahkan.');
    }

    public function editType(PaymentType $paymentType)
    {
        $types = PaymentType::withCount('payments')->get();
        return view('payments.types', compact('types', 'paymentType'));
    }

    public function updateType(Request $request, PaymentType $paymentType)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:payment_types,kode,' . $paymentType->id,
            'nama' => 'required',
            'nominal' => 'required|numeric|min:0',
            'periode' => 'required|in:bulanan,tahunan,sekali',
        ]);

        $paymentType->update($validated);
        return redirect()->route('payments.types')->with('success', 'Jenis pembayaran berhasil diperbarui.');
    }

    public function destroyType(PaymentType $paymentType)
    {
        if ($paymentType->payments()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus jenis pembayaran yang sudah memiliki transaksi.');
        }

        $paymentType->delete();
        return redirect()->route('payments.types')->with('success', 'Jenis pembayaran berhasil dihapus.');
    }
}

