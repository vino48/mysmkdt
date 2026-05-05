<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\StudentAchievement;
use App\Models\Student;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request)
    {
        $query = StudentAchievement::with(['student.classRoom']);

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $achievements = $query->orderByDesc('tanggal')->paginate(20);
        return view('achievements.index', compact('achievements'));
    }

    public function create()
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('achievements.form', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:akademik,non_akademik,keagamaan',
            'nama_prestasi' => 'required|string|max:255',
            'tingkat' => 'required|in:sekolah,kecamatan,kabupaten,provinsi,nasional,internasional',
            'peringkat' => 'nullable|string|max:50',
            'keterangan' => 'nullable',
        ]);

        $validated['verified_by'] = auth()->id();
        StudentAchievement::create($validated);

        return redirect()->route('achievements.index')->with('success', 'Prestasi berhasil dicatat.');
    }

    public function edit(StudentAchievement $achievement)
    {
        $students = Student::where('status', 'aktif')->orderBy('nama_lengkap')->get();
        return view('achievements.form', compact('achievement', 'students'));
    }

    public function update(Request $request, StudentAchievement $achievement)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:akademik,non_akademik,keagamaan',
            'nama_prestasi' => 'required|string|max:255',
            'tingkat' => 'required|in:sekolah,kecamatan,kabupaten,provinsi,nasional,internasional',
            'peringkat' => 'nullable|string|max:50',
            'keterangan' => 'nullable',
        ]);

        $achievement->update($validated);

        return redirect()->route('achievements.index')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(StudentAchievement $achievement)
    {
        $achievement->delete();
        return redirect()->route('achievements.index')->with('success', 'Prestasi berhasil dihapus.');
    }
}

