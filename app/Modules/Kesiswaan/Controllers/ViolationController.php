<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\StudentViolation;
use App\Models\Student;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentViolation::with(['student.classRoom', 'reporter']);

        if ($request->filled('search')) {
            $query->whereHas('student', fn($q) => $q->where('nama_lengkap', 'like', '%' . $request->search . '%'));
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $violations = $query->orderByDesc('tanggal')->paginate(20);

        // Top siswa bermasalah
        $topViolators = StudentViolation::selectRaw('student_id, sum(poin) as total_poin, count(*) as total_kasus')
            ->groupBy('student_id')
            ->orderByDesc('total_poin')
            ->take(5)
            ->with('student')
            ->get();

        return view('violations.index', compact('violations', 'topViolators'));
    }

    public function create()
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('violations.form', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'kategori' => 'required|in:ringan,sedang,berat',
            'pelanggaran' => 'required',
            'poin' => 'required|integer|min:1',
            'sanksi' => 'nullable',
            'tindak_lanjut' => 'nullable',
        ]);

        $validated['reported_by'] = auth()->id();
        StudentViolation::create($validated);

        return redirect()->route('violations.index')->with('success', 'Pelanggaran berhasil dicatat.');
    }

    public function resolve(StudentViolation $violation)
    {
        $violation->update(['status' => 'resolved']);
        return back()->with('success', 'Pelanggaran ditandai selesai.');
    }

    public function edit(StudentViolation $violation)
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('violations.form', compact('violation', 'students'));
    }

    public function update(Request $request, StudentViolation $violation)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'kategori' => 'required|in:ringan,sedang,berat',
            'pelanggaran' => 'required',
            'poin' => 'required|integer|min:1',
            'sanksi' => 'nullable',
            'tindak_lanjut' => 'nullable',
            'status' => 'nullable|in:open,resolved',
        ]);

        $violation->update($validated);

        return redirect()->route('violations.index')->with('success', 'Pelanggaran berhasil diperbarui.');
    }

    public function destroy(StudentViolation $violation)
    {
        $violation->delete();
        return back()->with('success', 'Pelanggaran berhasil dihapus.');
    }
}

