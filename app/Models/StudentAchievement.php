<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAchievement extends Model
{
    protected $fillable = [
        'student_id', 'tanggal', 'jenis', 'nama_prestasi',
        'tingkat', 'peringkat', 'keterangan', 'verified_by',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
}
