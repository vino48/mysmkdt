<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAvailabilityDetail extends Model
{
    protected $fillable = [
        'teacher_availability_id', 'day_of_week',
        'is_available', 'available_slots', 'alasan',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'available_slots' => 'array',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function teacherAvailability()
    {
        return $this->belongsTo(TeacherAvailability::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Get day name
     */
    public function getDayNameAttribute(): string
    {
        return TeacherAvailability::DAYS[$this->day_of_week] ?? '-';
    }

    /**
     * Get available slots count
     */
    public function getAvailableSlotsCountAttribute(): int
    {
        if (!$this->is_available) {
            return 0;
        }

        return $this->available_slots ? count($this->available_slots) : 8;
    }

    /**
     * Get formatted available slots
     */
    public function getFormattedSlotsAttribute(): string
    {
        if (!$this->is_available) {
            return 'Tidak Bersedia';
        }

        if (is_null($this->available_slots)) {
            return 'Semua Jam (1-8)';
        }

        return 'Jam ' . implode(', ', $this->available_slots);
    }
}
