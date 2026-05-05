<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolSetting extends Model
{
    protected $fillable = [
        'academic_year_id',
        'academic_days',
        'time_slots_per_day',
        'lesson_duration',
        'break_times',
        'special_day_rules',
        'min_teacher_hours',
        'max_teacher_hours',
        'p5_enabled',
        'p5_allocation_type',
        'p5_projects_per_semester',
        'p5_hours_per_week',
        'pkl_duration_months',
        'pkl_schedule_type',
        'is_active',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'academic_days' => 'integer',
            'time_slots_per_day' => 'integer',
            'lesson_duration' => 'integer',
            'break_times' => 'array',
            'special_day_rules' => 'array',
            'min_teacher_hours' => 'integer',
            'max_teacher_hours' => 'integer',
            'p5_enabled' => 'boolean',
            'p5_projects_per_semester' => 'integer',
            'p5_hours_per_week' => 'integer',
            'pkl_duration_months' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // ── Relationships ──

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ── Scopes ──

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    // ── Helpers ──

    public function getBreakTimesFormatted(): array
    {
        return $this->break_times ?? [];
    }

    public function getSpecialDayRulesFormatted(): array
    {
        return $this->special_day_rules ?? [];
    }

    public function isTeacherUnderLoad(int $totalHours): bool
    {
        return $totalHours < $this->min_teacher_hours;
    }

    public function isTeacherOverLoad(int $totalHours): bool
    {
        return $totalHours > $this->max_teacher_hours;
    }

    public function getTeacherLoadStatus(int $totalHours): string
    {
        if ($this->isTeacherUnderLoad($totalHours)) {
            return 'under_load';
        }
        
        if ($this->isTeacherOverLoad($totalHours)) {
            return 'over_load';
        }
        
        return 'normal';
    }
}
