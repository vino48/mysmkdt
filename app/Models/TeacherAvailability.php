<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherAvailability extends Model
{
    protected $fillable = [
        'teacher_id', 'academic_year_id', 'status',
        'total_days_available', 'total_slots_available',
        'catatan_guru', 'catatan_admin',
        'submitted_at', 'approved_at', 'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    // ─── Constants ───────────────────────────────────────────────

    const STATUS_DRAFT = 'draft';
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    const MIN_DAYS_REQUIRED = 4; // Minimal 4 hari kerja

    // Mapping hari: 1=Sabtu (hari pertama), 6=Kamis (hari terakhir)
    const DAYS = [
        1 => 'Sabtu',
        2 => 'Minggu',
        3 => 'Senin',
        4 => 'Selasa',
        5 => 'Rabu',
        6 => 'Kamis',
    ];

    // ─── Relationships ───────────────────────────────────────────

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function details()
    {
        return $this->hasMany(TeacherAvailabilityDetail::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeForAcademicYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', self::STATUS_SUBMITTED);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    // ─── Actions ─────────────────────────────────────────────────

    public function submit(): bool
    {
        if ($this->total_days_available < self::MIN_DAYS_REQUIRED) {
            return false;
        }

        $this->update([
            'status' => self::STATUS_SUBMITTED,
            'submitted_at' => now(),
        ]);

        return true;
    }

    public function approve(int $approvedBy): void
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'approved_at' => now(),
            'approved_by' => $approvedBy,
        ]);
    }

    public function reject(int $approvedBy, ?string $catatan = null): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'approved_by' => $approvedBy,
            'catatan_admin' => $catatan,
        ]);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Recalculate totals from details
     */
    public function recalculateTotals(): void
    {
        $details = $this->details;

        $daysAvailable = $details->where('is_available', true)->count();
        $slotsAvailable = $details->where('is_available', true)->sum(function ($detail) {
            $slots = $detail->available_slots;
            return $slots ? count($slots) : 8; // 8 = semua slot
        });

        $this->update([
            'total_days_available' => $daysAvailable,
            'total_slots_available' => $slotsAvailable,
        ]);
    }

    /**
     * Check if teacher is available on specific day and slot
     */
    public function isAvailableAt(int $dayOfWeek, int $slotNumber): bool
    {
        $detail = $this->details->where('day_of_week', $dayOfWeek)->first();

        if (!$detail || !$detail->is_available) {
            return false;
        }

        // Jika available_slots null = semua slot tersedia
        if (is_null($detail->available_slots)) {
            return true;
        }

        return in_array($slotNumber, $detail->available_slots);
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'submitted' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => '-',
        };
    }

    /**
     * Get status color (for badge)
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'gray',
            'submitted' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            default => 'gray',
        };
    }
}
