<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\BkSession;
use App\Models\Student;
use Illuminate\Http\Request;

class BkSessionController extends Controller
{
    public function index(Request $request)
    {
        $query = BkSession::with(['student.classRoom', 'counselor']);

        if ($request->filled('search')) {
            $query->whereHas('student', fn($q) => $q->where('nama_lengkap', 'like', '%' . $request->search . '%'));
        }
        if ($request->filled('jenis')) { $query->where('jenis', $request->jenis); }
        if ($request->filled('bidang')) { $query->where('bidang', $request->bidang); }
        if ($request->filled('status')) { $query->where('status', $request->status); }

        $sessions = $query->orderByDesc('tanggal')->paginate(20);
        return view('bk.sessions.index', compact('sessions'));
    }

    public function create()
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('bk.sessions.form', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'jenis' => 'required|in:individual,kelompok,klasikal,home_visit',
            'bidang' => 'required|in:pribadi,sosial,belajar,karir',
            'permasalahan' => 'required',
            'penanganan' => 'nullable',
            'hasil' => 'nullable',
            'tindak_lanjut' => 'nullable',
            'status' => 'required|in:selesai,lanjut,rujuk',
            'is_confidential' => 'boolean',
        ]);

        $validated['counselor_id'] = auth()->id();
        $validated['is_confidential'] = $request->boolean('is_confidential');
        BkSession::create($validated);

        return redirect()->route('bk.sessions.index')->with('success', 'Sesi konseling berhasil dicatat.');
    }

    public function edit(BkSession $session)
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('bk.sessions.form', compact('session', 'students'));
    }

    public function update(Request $request, BkSession $session)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'nullable',
            'jam_selesai' => 'nullable',
            'jenis' => 'required|in:individual,kelompok,klasikal,home_visit',
            'bidang' => 'required|in:pribadi,sosial,belajar,karir',
            'permasalahan' => 'required',
            'penanganan' => 'nullable',
            'hasil' => 'nullable',
            'tindak_lanjut' => 'nullable',
            'status' => 'required|in:selesai,lanjut,rujuk',
            'is_confidential' => 'boolean',
        ]);

        $validated['is_confidential'] = $request->boolean('is_confidential');
        $session->update($validated);

        return redirect()->route('bk.sessions.index')->with('success', 'Sesi konseling berhasil diperbarui.');
    }

    public function destroy(BkSession $session)
    {
        $session->delete();
        return back()->with('success', 'Sesi konseling berhasil dihapus.');
    }
}

