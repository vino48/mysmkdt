<?php

namespace App\Modules\MasterData\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\CompetencySkill;
use App\Models\User;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassRoom::with(['competencySkill', 'waliKelas']);

        if ($request->filled('search')) {
            $query->where('nama_kelas', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        if ($request->filled('competency_skill_id')) {
            $query->where('competency_skill_id', $request->competency_skill_id);
        }

        $classes = $query->orderBy('tingkat')->orderBy('nama_kelas')->paginate(25);
        $skills = CompetencySkill::where('is_active', true)->get();
        return view('master.classes.index', compact('classes', 'skills'));
    }

    public function create()
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        $teachers = User::orderBy('nama_lengkap')->get();
        return view('master.classes.form', compact('skills', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|unique:classes',
            'tingkat' => 'required|in:10,11,12',
            'nomor_kelas' => 'required|integer|min:1',
            'competency_skill_id' => 'required|exists:competency_skills,id',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'ruang_kelas' => 'nullable',
            'kapasitas' => 'required|integer|min:1',
            'tahun_ajaran' => 'required',
        ]);

        ClassRoom::create($validated);
        return redirect()->route('classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(ClassRoom $class)
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        $teachers = User::orderBy('nama_lengkap')->get();
        return view('master.classes.form', ['classRoom' => $class, 'skills' => $skills, 'teachers' => $teachers]);
    }

    public function update(Request $request, ClassRoom $class)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|unique:classes,nama_kelas,' . $class->id,
            'tingkat' => 'required|in:10,11,12',
            'nomor_kelas' => 'required|integer|min:1',
            'competency_skill_id' => 'required|exists:competency_skills,id',
            'wali_kelas_id' => 'nullable|exists:users,id',
            'ruang_kelas' => 'nullable',
            'kapasitas' => 'required|integer|min:1',
            'tahun_ajaran' => 'required',
        ]);

        $class->update($validated);
        return redirect()->route('classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(ClassRoom $class)
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}

