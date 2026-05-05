<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeacherWorkloadAllocation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'academic_year_id',
        'teacher_id',
        'subject_id',
        'class_room_id',
        'allocated_hours',
        'allocation_type',
        'status',
        'notes',
        'rejection_reason',
        'created_by',
        'approved_by',
        'submitted_at',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'allocated_hours' => 'integer',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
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

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function classRoom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'workload_allocation_id');
    }

    // ── Scopes ──

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeApproved($query)
    {
        return $query->whereIn('status', ['approved', 'active']);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['draft', 'submitted']);
    }

    public function scopeForTeacher($query, $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    public function scopeForAcademicYear($query, $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeRegular($query)
    {
        return $query->where('allocation_type', 'regular');
    }

    public function scopeP5($query)
    {
        return $query->where('allocation_type', 'p5');
    }

    // ── Helpers ──

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function canBeEdited(): bool
    {
        return in_array($this->status, ['draft', 'rejected']);
    }

    public function canBeSubmitted(): bool
    {
        return $this->status === 'draft';
    }

    public function canBeApproved(): bool
    {
        return $this->status === 'submitted';
    }

    public function canBeActivated(): bool
    {
        return $this->status === 'approved';
    }

    // ── Accessors ──

    public function getHoursPerWeekAttribute()
    {
        return $this->allocated_hours;
    }

    // ── Actions ──

    public function submit(): bool
    {
        if (!$this->canBeSubmitted()) {
            return false;
        }

        $this->status = 'submitted';
        $this->submitted_at = now();
        
        return $this->save();
    }

    public function approve(int $approverId): bool
    {
        if (!$this->canBeApproved()) {
            return false;
        }

        $this->status = 'approved';
        $this->approved_by = $approverId;
        $this->approved_at = now();
        
        return $this->save();
    }

    public function reject(int $approverId, string $reason): bool
    {
        if (!$this->canBeApproved()) {
            return false;
        }

        $this->status = 'rejected';
        $this->approved_by = $approverId;
        $this->rejection_reason = $reason;
        $this->approved_at = now();
        
        return $this->save();
    }

    public function activate(): bool
    {
        if (!$this->canBeActivated()) {
            return false;
        }

        $this->status = 'active';
        
        return $this->save();
    }

    public function getAllocationTypeLabel(): string
    {
        $labels = [
            'regular' => 'Reguler',
            'p5' => 'P5',
            'pkl_supervision' => 'Pembimbingan PKL',
            'extracurricular' => 'Ekstrakurikuler',
        ];

        return $labels[$this->allocation_type] ?? $this->allocation_type;
    }

    public function getStatusLabel(): string
    {
        $labels = [
            'draft' => 'Draft',
            'submitted' => 'Menunggu Approval',
            'approved' => 'Disetujui',
            'active' => 'Aktif',
            'rejected' => 'Ditolak',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClass(): string
    {
        $classes = [
            'draft' => 'badge-secondary',
            'submitted' => 'badge-warning',
            'approved' => 'badge-info',
            'active' => 'badge-success',
            'rejected' => 'badge-danger',
        ];

        return $classes[$this->status] ?? 'badge-secondary';
    }
}
