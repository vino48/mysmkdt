<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherWorkload extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'academic_year_id',
        'semester',
        'target_hours_per_week',
        'actual_hours_per_week',
        'total_classes',
        'subject_distribution',
        'status',
    ];

    protected $casts = [
        'subject_distribution' => 'array',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function updateWorkload(int $actualHours, int $totalClasses, array $distribution): void
    {
        $status = match (true) {
            $actualHours < $this->target_hours_per_week => 'under',
            $actualHours > $this->target_hours_per_week => 'over',
            default => 'meet',
        };

        $this->update([
            'actual_hours_per_week' => $actualHours,
            'total_classes' => $totalClasses,
            'subject_distribution' => $distribution,
            'status' => $status,
        ]);
    }

    public function getWorkloadPercentage(): float
    {
        if ($this->target_hours_per_week == 0) {
            return 0;
        }

        return round(($this->actual_hours_per_week / $this->target_hours_per_week) * 100, 2);
    }

    public function isUnderloaded(): bool
    {
        return $this->status === 'under';
    }

    public function isOverloaded(): bool
    {
        return $this->status === 'over';
    }

    public function meetsTarget(): bool
    {
        return $this->status === 'meet';
    }
}
