<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimeSlot extends Model
{
    protected $fillable = [
        'academic_year_id',
        'day_of_week',
        'slot_number',
        'start_time',
        'end_time',
        'is_break',
        'break_duration',
        'is_active',
        'label',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'slot_number' => 'integer',
            'break_duration' => 'integer',
            'is_break' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // ── Relationships ──

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    // ── Scopes ──

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForDay($query, int $dayOfWeek)
    {
        return $query->where('day_of_week', $dayOfWeek);
    }

    public function scopeRegularSlots($query)
    {
        return $query->where('is_break', false);
    }

    public function scopeBreakSlots($query)
    {
        return $query->where('is_break', true);
    }

    public function scopeForAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    // ── Helpers ──

    public function getDayName(): string
    {
        $days = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        return $days[$this->day_of_week] ?? 'Unknown';
    }

    public function getTimeRange(): string
    {
        return "{$this->start_time} - {$this->end_time}";
    }

    public function getDisplayLabel(): string
    {
        if ($this->is_break) {
            return $this->label ?? 'Istirahat';
        }

        return $this->label ?? "Jam ke-{$this->slot_number}";
    }

    public function getDurationMinutes(): int
    {
        $start = \Carbon\Carbon::parse($this->start_time);
        $end = \Carbon\Carbon::parse($this->end_time);
        
        return $start->diffInMinutes($end);
    }
}
