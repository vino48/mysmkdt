<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleConflict extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'conflict_type',
        'day',
        'time_slot',
        'start_time',
        'end_time',
        'conflict_description',
        'conflicting_schedules',
        'status',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'conflicting_schedules' => 'array',
        'resolved_at' => 'datetime',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function scopeDetected($query)
    {
        return $query->where('status', 'detected');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('conflict_type', $type);
    }

    public function resolve(int $userId): void
    {
        $this->update([
            'status' => 'resolved',
            'resolved_by' => $userId,
            'resolved_at' => now(),
        ]);
    }

    public function ignore(int $userId): void
    {
        $this->update([
            'status' => 'ignored',
            'resolved_by' => $userId,
            'resolved_at' => now(),
        ]);
    }
}
