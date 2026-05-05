<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingImplementationMonitoring extends Model
{
    protected $fillable = [
        'teacher_id',
        'subject_id',
        'class_id',
        'academic_year_id',
        'semester',
        'total_meetings',
        'completed_meetings',
        'attendance_percentage',
        'scoring_completeness',
        'report_card_completeness',
        'last_updated_at',
    ];

    protected $casts = [
        'total_meetings' => 'integer',
        'completed_meetings' => 'integer',
        'attendance_percentage' => 'integer',
        'scoring_completeness' => 'integer',
        'report_card_completeness' => 'integer',
        'last_updated_at' => 'datetime',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function scopeByTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeBySemester($query, int $academicYearId, string $semester)
    {
        return $query->where('academic_year_id', $academicYearId)
                     ->where('semester', $semester);
    }
}
