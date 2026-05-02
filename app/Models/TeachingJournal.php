<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeachingJournal extends Model
{
    protected $fillable = [
        'attendance_teaching_id', 'schedule_id', 'teacher_id',
        'tanggal', 'materi_ajar', 'kegiatan_pembelajaran',
        'catatan', 'siswa_tidak_hadir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'siswa_tidak_hadir' => 'array',
        ];
    }

    public function attendanceTeaching()
    {
        return $this->belongsTo(AttendanceTeaching::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
