<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'kode_mapel', 'nama_mapel', 'kategori', 'competency_skill_id',
        'jam_per_minggu', 'kkm', 'deskripsi', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function competencySkill()
    {
        return $this->belongsTo(CompetencySkill::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // ── Accessors ──

    public function getNameAttribute()
    {
        return $this->nama_mapel;
    }

    public function getCodeAttribute()
    {
        return $this->kode_mapel;
    }
}
