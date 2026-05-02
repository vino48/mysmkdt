<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceTeaching extends Model
{
    protected $table = 'attendance_teaching';

    protected $fillable = [
        'schedule_id', 'teacher_id', 'tanggal', 'jam_mulai_actual',
        'jam_selesai_actual', 'status', 'keterangan', 'jumlah_siswa_hadir',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function teachingJournal()
    {
        return $this->hasOne(TeachingJournal::class);
    }
}
