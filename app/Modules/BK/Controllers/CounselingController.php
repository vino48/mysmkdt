<?php

namespace App\Modules\BK\Controllers;

use App\Http\Controllers\Controller;

use App\Models\CounselingRecord;
use App\Models\Student;
use Illuminate\Http\Request;

class CounselingController extends Controller
{
    public function index(Request $request)
    {
        $query = CounselingRecord::with(['student.classRoom', 'counselor']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%');
            });
        }

        $records = $query->orderByDesc('tanggal')->paginate(20);
        return view('counseling.index', compact('records'));
    }

    public function create()
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('counseling.form', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'jenis_bimbingan' => 'required|in:pribadi,sosial,belajar,karir',
            'permasalahan' => 'required',
            'solusi' => 'nullable',
            'tindak_lanjut' => 'nullable',
            'is_confidential' => 'boolean',
        ]);

        $validated['counselor_id'] = auth()->id();
        $validated['is_confidential'] = $request->boolean('is_confidential');

        CounselingRecord::create($validated);
        return redirect()->route('counseling.index')->with('success', 'Catatan BK berhasil disimpan.');
    }

    public function edit(CounselingRecord $counseling)
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('counseling.form', compact('counseling', 'students'));
    }

    public function update(Request $request, CounselingRecord $counseling)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'jenis_bimbingan' => 'required|in:pribadi,sosial,belajar,karir',
            'permasalahan' => 'required',
            'solusi' => 'nullable',
            'tindak_lanjut' => 'nullable',
            'status' => 'required|in:open,in_progress,closed',
            'is_confidential' => 'boolean',
        ]);

        $validated['is_confidential'] = $request->boolean('is_confidential');

        $counseling->update($validated);
        return redirect()->route('counseling.index')->with('success', 'Catatan BK berhasil diperbarui.');
    }

    public function destroy(CounselingRecord $counseling)
    {
        $counseling->delete();
        return redirect()->route('counseling.index')->with('success', 'Catatan BK berhasil dihapus.');
    }
}

