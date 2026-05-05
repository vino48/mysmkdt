<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherWorkloadSummary extends Model
{
    protected $fillable = [
        'academic_year_id',
        'teacher_id',
        'total_regular_hours',
        'total_p5_hours',
        'total_pkl_hours',
        'total_extra_hours',
        'grand_total_hours',
        'status',
        'last_calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'total_regular_hours' => 'integer',
            'total_p5_hours' => 'integer',
            'total_pkl_hours' => 'integer',
            'total_extra_hours' => 'integer',
            'grand_total_hours' => 'integer',
            'last_calculated_at' => 'datetime',
        ];
    }

    // ── Relationships ──

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // ── Scopes ──

    public function scopeUnderLoad($query)
    {
        return $query->where('status', 'under_load');
    }

    public function scopeNormal($query)
    {
        return $query->where('status', 'normal');
    }

    public function scopeOverLoad($query)
    {
        return $query->where('status', 'over_load');
    }

    public function scopeForAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    // ── Helpers ──

    public function isUnderLoad(): bool
    {
        return $this->status === 'under_load';
    }

    public function isNormal(): bool
    {
        return $this->status === 'normal';
    }

    public function isOverLoad(): bool
    {
        return $this->status === 'over_load';
    }

    public function getStatusLabel(): string
    {
        $labels = [
            'under_load' => 'Kurang Jam',
            'normal' => 'Normal',
            'over_load' => 'Kelebihan Jam',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClass(): string
    {
        $classes = [
            'under_load' => 'badge-warning',
            'normal' => 'badge-success',
            'over_load' => 'badge-danger',
        ];

        return $classes[$this->status] ?? 'badge-secondary';
    }

    public function getProgressPercentage(int $minHours = 18, int $maxHours = 30): float
    {
        if ($this->grand_total_hours <= 0) {
            return 0;
        }

        return min(100, ($this->grand_total_hours / $maxHours) * 100);
    }

    public function getProgressBarClass(): string
    {
        return match ($this->status) {
            'under_load' => 'bg-warning',
            'normal' => 'bg-success',
            'over_load' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
