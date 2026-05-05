<?php

namespace App\Modules\MasterData\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CompetencySkill;
use App\Models\User;
use Illuminate\Http\Request;

class CompetencySkillController extends Controller
{
    public function index()
    {
        $skills = CompetencySkill::with('kaprodi')->orderBy('kode_kompetensi')->get();
        return view('master.competency-skills.index', compact('skills'));
    }

    public function create()
    {
        $teachers = User::orderBy('nama_lengkap')->get();
        return view('master.competency-skills.form', compact('teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kompetensi' => 'required|unique:competency_skills',
            'nama_kompetensi' => 'required',
            'bidang_keahlian' => 'nullable',
            'kaprodi_id' => 'nullable|exists:users,id',
            'deskripsi' => 'nullable',
        ]);

        CompetencySkill::create($validated);
        return redirect()->route('competency-skills.index')->with('success', 'Kompetensi keahlian berhasil ditambahkan.');
    }

    public function edit(CompetencySkill $competencySkill)
    {
        $teachers = User::orderBy('nama_lengkap')->get();
        return view('master.competency-skills.form', compact('competencySkill', 'teachers'));
    }

    public function update(Request $request, CompetencySkill $competencySkill)
    {
        $validated = $request->validate([
            'kode_kompetensi' => 'required|unique:competency_skills,kode_kompetensi,' . $competencySkill->id,
            'nama_kompetensi' => 'required',
            'bidang_keahlian' => 'nullable',
            'kaprodi_id' => 'nullable|exists:users,id',
            'deskripsi' => 'nullable',
        ]);

        $competencySkill->update($validated);
        return redirect()->route('competency-skills.index')->with('success', 'Kompetensi keahlian berhasil diperbarui.');
    }

    public function destroy(CompetencySkill $competencySkill)
    {
        $competencySkill->delete();
        return redirect()->route('competency-skills.index')->with('success', 'Kompetensi keahlian berhasil dihapus.');
    }
}

