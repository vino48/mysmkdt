<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Subject;
use App\Models\CompetencySkill;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Subject::with('competencySkill');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_mapel', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_mapel', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $subjects = $query->orderBy('kategori')->orderBy('nama_mapel')->paginate(25);
        return view('master.subjects.index', compact('subjects'));
    }

    public function create()
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        return view('master.subjects.form', compact('skills'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|unique:subjects',
            'nama_mapel' => 'required',
            'kategori' => 'required|in:normatif,adaptif,produktif',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'jam_per_minggu' => 'required|integer|min:1',
            'kkm' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable',
        ]);

        Subject::create($validated);
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function edit(Subject $subject)
    {
        $skills = CompetencySkill::where('is_active', true)->orderBy('kode_kompetensi')->get();
        return view('master.subjects.form', compact('subject', 'skills'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|unique:subjects,kode_mapel,' . $subject->id,
            'nama_mapel' => 'required',
            'kategori' => 'required|in:normatif,adaptif,produktif',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'jam_per_minggu' => 'required|integer|min:1',
            'kkm' => 'required|integer|min:0|max:100',
            'deskripsi' => 'nullable',
        ]);

        $subject->update($validated);
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}




