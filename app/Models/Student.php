<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'external_id', 'nis', 'nisn', 'nama_lengkap', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'no_hp', 'email',
        'nama_ayah', 'nama_ibu', 'no_hp_ortu', 'class_id', 'status',
        'tahun_masuk', 'last_synced_at', 'sync_status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'last_synced_at' => 'datetime',
        ];
    }

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function scores()
    {
        return $this->hasMany(StudentScore::class);
    }

    public function counselingRecords()
    {
        return $this->hasMany(CounselingRecord::class);
    }
}
