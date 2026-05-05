<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\BkReferral;
use App\Models\BkSession;
use App\Models\Student;
use Illuminate\Http\Request;

class BkReferralController extends Controller
{
    public function index(Request $request)
    {
        $query = BkReferral::with(['student.classRoom', 'counselor', 'session']);
        if ($request->filled('search')) {
            $query->whereHas('student', fn($q) => $q->where('nama_lengkap', 'like', '%' . $request->search . '%'));
        }
        if ($request->filled('status')) { $query->where('status', $request->status); }

        $referrals = $query->orderByDesc('tanggal_rujuk')->paginate(20);
        return view('bk.referrals.index', compact('referrals'));
    }

    public function create()
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        $sessions = BkSession::where('status', 'rujuk')->with('student')->orderByDesc('tanggal')->get();
        return view('bk.referrals.form', compact('students', 'sessions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'session_id' => 'nullable|exists:bk_sessions,id',
            'tanggal_rujuk' => 'required|date',
            'tujuan_rujukan' => 'required|in:psikolog,psikiater,dokter,lembaga_sosial,pihak_berwajib,lainnya',
            'nama_tujuan' => 'required|max:255',
            'kontak_tujuan' => 'nullable',
            'alasan_rujukan' => 'required',
            'catatan' => 'nullable',
        ]);

        $validated['counselor_id'] = auth()->id();
        BkReferral::create($validated);
        return redirect()->route('bk.referrals.index')->with('success', 'Rujukan berhasil dibuat.');
    }

    public function updateStatus(Request $request, BkReferral $referral)
    {
        $request->validate([
            'status' => 'required|in:dirujuk,diterima,selesai,batal',
            'hasil_rujukan' => 'nullable',
        ]);

        $data = ['status' => $request->status];
        if ($request->filled('hasil_rujukan')) $data['hasil_rujukan'] = $request->hasil_rujukan;
        if (in_array($request->status, ['selesai', 'batal'])) $data['tanggal_feedback'] = now();

        $referral->update($data);
        return back()->with('success', 'Status rujukan berhasil diperbarui.');
    }

    public function destroy(BkReferral $referral)
    {
        $referral->delete();
        return back()->with('success', 'Rujukan berhasil dihapus.');
    }
}

