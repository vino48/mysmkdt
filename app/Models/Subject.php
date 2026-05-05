<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'kode_mapel', 'nama_mapel', 'kategori', 'competency_skill_id',
        'jam_per_minggu', 'kkm', 'deskripsi', 'is_active',
        // Kolom baru
        'kelompok', 'sub_kategori',
        'min_consecutive_slots', 'max_consecutive_slots',
        'tingkat_berlaku', 'is_muatan_lokal', 'is_pilihan',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_muatan_lokal' => 'boolean',
            'is_pilihan' => 'boolean',
            'tingkat_berlaku' => 'array',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function competencySkill()
    {
        return $this->belongsTo(CompetencySkill::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function curriculumStructureSubjects()
    {
        return $this->hasMany(CurriculumStructureSubject::class);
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

    public function scopeForTingkat($query, int $tingkat)
    {
        return $query->whereJsonContains('tingkat_berlaku', $tingkat);
    }

    // ─── Accessors ───────────────────────────────────────────────

    public function getNameAttribute()
    {
        return $this->nama_mapel;
    }

    public function getCodeAttribute()
    {
        return $this->kode_mapel;
    }

    public function getKelompokLabelAttribute(): string
    {
        return match ($this->kelompok) {
            'A' => 'Umum',
            'B' => 'Kejuruan',
            'C' => 'Muatan Lokal',
            default => '-',
        };
    }
}
