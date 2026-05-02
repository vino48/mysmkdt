<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkReferral extends Model
{
    protected $fillable = [
        'student_id', 'counselor_id', 'session_id', 'tanggal_rujuk',
        'tujuan_rujukan', 'nama_tujuan', 'kontak_tujuan', 'alasan_rujukan',
        'catatan', 'status', 'tanggal_feedback', 'hasil_rujukan',
    ];

    protected function casts(): array
    {
        return ['tanggal_rujuk' => 'date', 'tanggal_feedback' => 'date'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function counselor() { return $this->belongsTo(User::class, 'counselor_id'); }
    public function session() { return $this->belongsTo(BkSession::class, 'session_id'); }
}
