<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentScore extends Model
{
    protected $fillable = [
        'student_id', 'subject_id', 'academic_year_id', 'teacher_id',
        'jenis_penilaian', 'nilai', 'deskripsi', 'predikat',
    ];

    protected function casts(): array
    {
        return ['nilai' => 'decimal:2'];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
