<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'nama_kelas', 'tingkat', 'nomor_kelas', 'competency_skill_id',
        'wali_kelas_id', 'ruang_kelas', 'kapasitas', 'tahun_ajaran', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function competencySkill()
    {
        return $this->belongsTo(CompetencySkill::class);
    }

    public function waliKelas()
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }

    // ── Accessors ──

    public function getNameAttribute()
    {
        return $this->nama_kelas;
    }
}
