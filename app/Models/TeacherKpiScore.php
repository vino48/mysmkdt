<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherKpiScore extends Model
{
    protected $fillable = [
        'teacher_id',
        'kpi_criteria_id',
        'academic_year_id',
        'semester',
        'score',
        'notes',
        'calculated_at',
    ];

    protected $casts = [
        'score' => 'integer',
        'calculated_at' => 'datetime',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(KpiCriteria::class, 'kpi_criteria_id');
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
