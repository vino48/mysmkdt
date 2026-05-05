<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'template_name',
        'time_slots',
        'days',
        'break_times',
        'is_active',
    ];

    protected $casts = [
        'time_slots' => 'array',
        'days' => 'array',
        'break_times' => 'array',
        'is_active' => 'boolean',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function getTotalSlotsPerDay(): int
    {
        return count($this->time_slots);
    }

    public function getTotalDays(): int
    {
        return count($this->days);
    }

    public function getTimeSlot(int $jamKe): ?array
    {
        return collect($this->time_slots)->firstWhere('jam_ke', $jamKe);
    }
}
