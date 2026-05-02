<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkSession extends Model
{
    protected $fillable = [
        'student_id', 'counselor_id', 'tanggal', 'jam_mulai', 'jam_selesai',
        'jenis', 'bidang', 'permasalahan', 'penanganan', 'hasil',
        'tindak_lanjut', 'status', 'is_confidential',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_confidential' => 'boolean',
        ];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function counselor() { return $this->belongsTo(User::class, 'counselor_id'); }
    public function referrals() { return $this->hasMany(BkReferral::class, 'session_id'); }
}
