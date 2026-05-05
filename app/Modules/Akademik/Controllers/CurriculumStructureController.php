<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\CompetencySkill;
use App\Models\CurriculumStructure;
use App\Models\CurriculumStructureSubject;
use App\Models\Subject;
use Illuminate\Http\Request;

class CurriculumStructureController extends Controller
{
    /**
     * Dashboard Struktur Kurikulum
     */
    public function index(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        $structures = CurriculumStructure::with(['academicYear', 'competencySkill', 'subjects.subject'])
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->orderBy('tingkat')
            ->get();

        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $competencySkills = CompetencySkill::where('is_active', true)->orderBy('nama_kompetensi')->get();

        return view('akademik.curriculum-structure.index', compact(
            'structures', 'academicYears', 'competencySkills', 'academicYearId'
        ));
    }

    /**
     * Form tambah struktur kurikulum
     */
    public function create()
    {
        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $competencySkills = CompetencySkill::where('is_active', true)->orderBy('nama_kompetensi')->get();
        $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();

        return view('akademik.curriculum-structure.form', compact(
            'academicYears', 'competencySkills', 'subjects'
        ));
    }

    /**
     * Simpan struktur kurikulum baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'nama_struktur' => 'required|string|max:255',
            'tingkat' => 'required|integer|in:10,11,12,13',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'minggu_efektif_per_tahun' => 'required|integer|min:1|max:52',
            'minggu_efektif_per_semester' => 'required|integer|min:1|max:26',
            'jp_per_hari' => 'required|integer|min:1|max:12',
            'durasi_jp_menit' => 'required|integer|min:30|max:60',
            'hari_belajar_per_minggu' => 'required|integer|min:5|max:7',
            'total_jp_p5_per_tahun' => 'nullable|integer|min:0',
            'total_jp_p5_per_minggu' => 'nullable|integer|min:0',
            'p5_schedule_type' => 'nullable|in:separate,integrated,block',
            'has_pkl' => 'boolean',
            'pkl_semester' => 'nullable|integer|in:1,2',
            'pkl_minggu' => 'nullable|integer|min:1|max:36',
            'pkl_jp_per_minggu' => 'nullable|integer|min:1|max:60',
            'catatan' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['has_pkl'] = $request->boolean('has_pkl');

        $structure = CurriculumStructure::create($validated);

        return redirect()->route('akademik.curriculum-structure.edit', $structure)
            ->with('success', 'Struktur kurikulum berhasil dibuat. Silakan tambahkan mata pelajaran.');
    }

    /**
     * Form edit struktur kurikulum + manage subjects
     */
    public function edit(CurriculumStructure $curriculumStructure)
    {
        $curriculumStructure->load(['subjects.subject', 'academicYear', 'competencySkill']);

        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $competencySkills = CompetencySkill::where('is_active', true)->orderBy('nama_kompetensi')->get();
        $subjects = Subject::where('is_active', true)->orderBy('nama_mapel')->get();

        // Group subjects by kelompok
        $subjectsByKelompok = $curriculumStructure->subjects->groupBy('kelompok');

        return view('akademik.curriculum-structure.form', compact(
            'curriculumStructure', 'academicYears', 'competencySkills', 'subjects', 'subjectsByKelompok'
        ));
    }

    /**
     * Update struktur kurikulum
     */
    public function update(Request $request, CurriculumStructure $curriculumStructure)
    {
        $validated = $request->validate([
            'nama_struktur' => 'required|string|max:255',
            'tingkat' => 'required|integer|in:10,11,12,13',
            'competency_skill_id' => 'nullable|exists:competency_skills,id',
            'minggu_efektif_per_tahun' => 'required|integer|min:1|max:52',
            'minggu_efektif_per_semester' => 'required|integer|min:1|max:26',
            'jp_per_hari' => 'required|integer|min:1|max:12',
            'durasi_jp_menit' => 'required|integer|min:30|max:60',
            'hari_belajar_per_minggu' => 'required|integer|min:5|max:7',
            'total_jp_p5_per_tahun' => 'nullable|integer|min:0',
            'total_jp_p5_per_minggu' => 'nullable|integer|min:0',
            'p5_schedule_type' => 'nullable|in:separate,integrated,block',
            'has_pkl' => 'boolean',
            'pkl_semester' => 'nullable|integer|in:1,2',
            'pkl_minggu' => 'nullable|integer|min:1|max:36',
            'pkl_jp_per_minggu' => 'nullable|integer|min:1|max:60',
            'catatan' => 'nullable|string',
        ]);

        $validated['has_pkl'] = $request->boolean('has_pkl');

        $curriculumStructure->update($validated);
        $curriculumStructure->recalculateTotals();

        return redirect()->route('akademik.curriculum-structure.edit', $curriculumStructure)
            ->with('success', 'Struktur kurikulum berhasil diperbarui.');
    }

    /**
     * Hapus struktur kurikulum
     */
    public function destroy(CurriculumStructure $curriculumStructure)
    {
        $curriculumStructure->delete();

        return redirect()->route('akademik.curriculum-structure.index')
            ->with('success', 'Struktur kurikulum berhasil dihapus.');
    }

    // ─── Subject Management ──────────────────────────────────────

    /**
     * Tambah mata pelajaran ke struktur kurikulum
     */
    public function addSubject(Request $request, CurriculumStructure $curriculumStructure)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'kelompok' => 'required|in:A,B,C',
            'kategori' => 'required|string|max:50',
            'jp_per_minggu' => 'required|integer|min:1|max:20',
            'min_consecutive_slots' => 'required|integer|min:1|max:8',
            'max_consecutive_slots' => 'required|integer|min:1|max:8',
            'semester_berlaku' => 'required|in:1,2,both',
            'is_muatan_lokal' => 'boolean',
            'is_pilihan' => 'boolean',
            'catatan' => 'nullable|string',
        ]);

        // Hitung JP per tahun dan per semester
        $validated['jp_per_tahun'] = $validated['jp_per_minggu'] * $curriculumStructure->minggu_efektif_per_tahun;
        $validated['jp_per_semester'] = $validated['jp_per_minggu'] * $curriculumStructure->minggu_efektif_per_semester;
        $validated['is_muatan_lokal'] = $request->boolean('is_muatan_lokal');
        $validated['is_pilihan'] = $request->boolean('is_pilihan');
        $validated['urutan'] = $curriculumStructure->subjects()->where('kelompok', $validated['kelompok'])->count() + 1;

        $curriculumStructure->subjects()->create($validated);
        $curriculumStructure->recalculateTotals();

        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Update mata pelajaran dalam struktur kurikulum
     */
    public function updateSubject(Request $request, CurriculumStructure $curriculumStructure, CurriculumStructureSubject $subject)
    {
        $validated = $request->validate([
            'jp_per_minggu' => 'required|integer|min:1|max:20',
            'min_consecutive_slots' => 'required|integer|min:1|max:8',
            'max_consecutive_slots' => 'required|integer|min:1|max:8',
            'semester_berlaku' => 'required|in:1,2,both',
            'is_muatan_lokal' => 'boolean',
            'is_pilihan' => 'boolean',
            'catatan' => 'nullable|string',
        ]);

        $validated['jp_per_tahun'] = $validated['jp_per_minggu'] * $curriculumStructure->minggu_efektif_per_tahun;
        $validated['jp_per_semester'] = $validated['jp_per_minggu'] * $curriculumStructure->minggu_efektif_per_semester;
        $validated['is_muatan_lokal'] = $request->boolean('is_muatan_lokal');
        $validated['is_pilihan'] = $request->boolean('is_pilihan');

        $subject->update($validated);
        $curriculumStructure->recalculateTotals();

        return back()->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Hapus mata pelajaran dari struktur kurikulum
     */
    public function removeSubject(CurriculumStructure $curriculumStructure, CurriculumStructureSubject $subject)
    {
        $subject->delete();
        $curriculumStructure->recalculateTotals();

        return back()->with('success', 'Mata pelajaran berhasil dihapus dari struktur.');
    }

    /**
     * Copy struktur dari tahun ajaran sebelumnya
     */
    public function copy(Request $request)
    {
        $validated = $request->validate([
            'source_academic_year_id' => 'required|exists:academic_years,id',
            'target_academic_year_id' => 'required|exists:academic_years,id|different:source_academic_year_id',
        ]);

        $sourceStructures = CurriculumStructure::with('subjects')
            ->where('academic_year_id', $validated['source_academic_year_id'])
            ->get();

        foreach ($sourceStructures as $source) {
            $newStructure = $source->replicate();
            $newStructure->academic_year_id = $validated['target_academic_year_id'];
            $newStructure->created_by = auth()->id();
            $newStructure->save();

            foreach ($source->subjects as $subject) {
                $newSubject = $subject->replicate();
                $newSubject->curriculum_structure_id = $newStructure->id;
                $newSubject->save();
            }
        }

        return redirect()->route('akademik.curriculum-structure.index', [
            'academic_year_id' => $validated['target_academic_year_id']
        ])->with('success', 'Struktur kurikulum berhasil disalin dari tahun ajaran sebelumnya.');
    }
}
