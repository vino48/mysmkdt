<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiMonitoringLog extends Model
{
    protected $fillable = [
        'teacher_id',
        'academic_year_id',
        'semester',
        'category',
        'action',
        'details',
        'score_impact',
        'logged_at',
    ];

    protected $casts = [
        'score_impact' => 'integer',
        'logged_at' => 'datetime',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function scopeByTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function scopeBySemester($query, int $academicYearId, string $semester)
    {
        return $query->where('academic_year_id', $academicYearId)
                     ->where('semester', $semester);
    }
}
