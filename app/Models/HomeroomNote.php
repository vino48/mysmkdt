<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeroomNote extends Model
{
    protected $fillable = [
        'student_id', 'academic_year_id', 'teacher_id', 'tipe',
        'catatan_akademik', 'catatan_sikap', 'catatan_kehadiran', 'rekomendasi',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
}
