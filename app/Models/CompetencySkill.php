<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetencySkill extends Model
{
    protected $fillable = [
        'kode_kompetensi', 'nama_kompetensi', 'bidang_keahlian',
        'kaprodi_id', 'deskripsi', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function kaprodi()
    {
        return $this->belongsTo(User::class, 'kaprodi_id');
    }

    public function classes()
    {
        return $this->hasMany(ClassRoom::class, 'competency_skill_id');
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }
}
