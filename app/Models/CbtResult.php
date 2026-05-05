<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Subject;
use App\Models\AcademicYear;

class CbtResult extends Model
{
    protected $fillable = [
        'student_id',
        'subject_id',
        'academic_year_id',
        'semester',
        'jenis_penilaian',
        'nilai',
        'source',
        'payload',
        'imported_at',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'payload' => 'array',
        'imported_at' => 'datetime',
    ];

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
}
