<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CompetencySkill;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('competencySkill');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $teachers = $query->orderBy('nama_lengkap')->paginate(25);
        return view('master.teachers.index', compact('teachers'));
    }

    public function create()
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        return view('master.teachers.form', compact('skills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:users',
            'nip' => 'nullable|unique:users',
            'jenis_kelamin' => 'nullable|in:L,P',
            'no_hp' => 'nullable',
            'jabatan' => 'nullable',
            'status_kepegawaian' => 'nullable',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'kode_guru_legacy' => 'nullable|integer',
        ]);

        $validated['id_kepegawaian'] = 'GTK-' . uniqid();
        $validated['password'] = bcrypt('password');
        $validated['sync_status'] = 'local';

        $user = User::create($validated);
        $user->assignRole('guru_mapel');

        return redirect()->route('teachers.index')->with('success', 'Guru/Pegawai berhasil ditambahkan.');
    }

    public function edit(User $teacher)
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        return view('master.teachers.form', compact('teacher', 'skills'));
    }

    public function update(Request $request, User $teacher)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required',
            'email' => 'required|email|unique:users,email,' . $teacher->id,
            'nip' => 'nullable|unique:users,nip,' . $teacher->id,
            'jenis_kelamin' => 'nullable|in:L,P',
            'no_hp' => 'nullable',
            'jabatan' => 'nullable',
            'status_kepegawaian' => 'nullable',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'kode_guru_legacy' => 'nullable|integer',
        ]);

        $teacher->update($validated);
        return redirect()->route('teachers.index')->with('success', 'Data guru/pegawai berhasil diperbarui.');
    }

    public function destroy(User $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Guru/Pegawai berhasil dihapus.');
    }
}
