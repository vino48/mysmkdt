<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurriculumStructureSubject extends Model
{
    protected $fillable = [
        'curriculum_structure_id', 'subject_id',
        'kelompok', 'kategori',
        'jp_per_minggu', 'jp_per_tahun', 'jp_per_semester',
        'min_consecutive_slots', 'max_consecutive_slots',
        'semester_berlaku', 'urutan',
        'is_muatan_lokal', 'is_pilihan', 'is_active', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'is_muatan_lokal' => 'boolean',
            'is_pilihan' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function curriculumStructure()
    {
        return $this->belongsTo(CurriculumStructure::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeKelompokUmum($query)
    {
        return $query->where('kelompok', 'A');
    }

    public function scopeKelompokKejuruan($query)
    {
        return $query->where('kelompok', 'B');
    }

    public function scopeMuatanLokal($query)
    {
        return $query->where('is_muatan_lokal', true);
    }

    public function scopePilihan($query)
    {
        return $query->where('is_pilihan', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('kelompok')->orderBy('urutan');
    }

    // ─── Helpers ─────────────────────────────────────────────────

    public function getKelompokLabelAttribute(): string
    {
        return match ($this->kelompok) {
            'A' => 'Kelompok A (Umum)',
            'B' => 'Kelompok B (Kejuruan)',
            'C' => 'Muatan Lokal',
            default => 'Lainnya',
        };
    }

    public function getKategoriLabelAttribute(): string
    {
        return match ($this->kategori) {
            'agama' => 'Pendidikan Agama',
            'pancasila' => 'Pendidikan Pancasila',
            'bahasa_indonesia' => 'Bahasa Indonesia',
            'matematika' => 'Matematika',
            'bahasa_inggris' => 'Bahasa Inggris',
            'informatika' => 'Informatika',
            'seni' => 'Seni Budaya',
            'pjok' => 'PJOK',
            'ipas' => 'Projek IPAS',
            'dasar_program' => 'Dasar-Dasar Program Keahlian',
            'konsentrasi' => 'Konsentrasi Keahlian',
            'projek_kreatif' => 'Projek Kreatif & Kewirausahaan',
            'pkl' => 'Praktik Kerja Lapangan',
            'pilihan' => 'Mata Pelajaran Pilihan',
            'muatan_lokal' => 'Muatan Lokal',
            default => ucfirst(str_replace('_', ' ', $this->kategori)),
        };
    }

    /**
     * Hitung JP per tahun berdasarkan minggu efektif
     */
    public function calculateJpPerTahun(): int
    {
        $mingguEfektif = $this->curriculumStructure->minggu_efektif_per_tahun ?? 36;
        return $this->jp_per_minggu * $mingguEfektif;
    }

    /**
     * Hitung JP per semester
     */
    public function calculateJpPerSemester(): int
    {
        $mingguPerSemester = $this->curriculumStructure->minggu_efektif_per_semester ?? 18;
        return $this->jp_per_minggu * $mingguPerSemester;
    }
}
