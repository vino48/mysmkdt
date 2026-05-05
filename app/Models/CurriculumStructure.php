<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumStructure extends Model
{
    protected $fillable = [
        'academic_year_id', 'nama_struktur', 'tingkat', 'competency_skill_id',
        'minggu_efektif_per_tahun', 'minggu_efektif_per_semester',
        'jp_per_hari', 'durasi_jp_menit', 'hari_belajar_per_minggu',
        'total_jp_intrakurikuler_per_tahun', 'total_jp_intrakurikuler_per_minggu',
        'total_jp_p5_per_tahun', 'total_jp_p5_per_minggu', 'p5_schedule_type',
        'total_jp_per_tahun', 'total_jp_per_minggu',
        'has_pkl', 'pkl_semester', 'pkl_minggu', 'pkl_jp_per_minggu',
        'is_active', 'catatan', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'has_pkl' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function competencySkill()
    {
        return $this->belongsTo(CompetencySkill::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subjects()
    {
        return $this->hasMany(CurriculumStructureSubject::class);
    }

    public function subjectsUmum()
    {
        return $this->subjects()->where('kelompok', 'A');
    }

    public function subjectsKejuruan()
    {
        return $this->subjects()->where('kelompok', 'B');
    }

    public function subjectsMuatanLokal()
    {
        return $this->subjects()->where('is_muatan_lokal', true);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForTingkat($query, int $tingkat)
    {
        return $query->where('tingkat', $tingkat);
    }

    public function scopeForAcademicYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Hitung total JP intrakurikuler dari detail subjects
     */
    public function recalculateTotals(): void
    {
        $subjects = $this->subjects()->where('is_active', true)->get();

        $totalJpPerMinggu = $subjects->sum('jp_per_minggu');
        $totalJpPerTahun = $totalJpPerMinggu * $this->minggu_efektif_per_tahun;

        $this->update([
            'total_jp_intrakurikuler_per_minggu' => $totalJpPerMinggu,
            'total_jp_intrakurikuler_per_tahun' => $totalJpPerTahun,
            'total_jp_per_minggu' => $totalJpPerMinggu + $this->total_jp_p5_per_minggu,
            'total_jp_per_tahun' => $totalJpPerTahun + $this->total_jp_p5_per_tahun,
        ]);
    }

    /**
     * Get label tingkat
     */
    public function getTingkatLabelAttribute(): string
    {
        return match ($this->tingkat) {
            10 => 'Kelas X',
            11 => 'Kelas XI',
            12 => 'Kelas XII',
            13 => 'Kelas XIII',
            default => 'Kelas ' . $this->tingkat,
        };
    }

    /**
     * Get label konsentrasi (atau "Semua Konsentrasi")
     */
    public function getKonsentrasiLabelAttribute(): string
    {
        return $this->competencySkill?->nama_kompetensi ?? 'Semua Konsentrasi';
    }
}
