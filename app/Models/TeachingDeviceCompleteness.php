<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachingDeviceCompleteness extends Model
{
    protected $fillable = [
        'teacher_id',
        'subject_id',
        'academic_year_id',
        'has_cp',
        'has_tp',
        'has_atp',
        'has_modul_ajar',
        'has_kktp',
        'completeness_percentage',
        'last_checked_at',
    ];

    protected $casts = [
        'has_cp' => 'boolean',
        'has_tp' => 'boolean',
        'has_atp' => 'boolean',
        'has_modul_ajar' => 'boolean',
        'has_kktp' => 'boolean',
        'completeness_percentage' => 'integer',
        'last_checked_at' => 'datetime',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function scopeByTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeIncomplete($query)
    {
        return $query->where('completeness_percentage', '<', 100);
    }

    public function scopeComplete($query)
    {
        return $query->where('completeness_percentage', 100);
    }
}
