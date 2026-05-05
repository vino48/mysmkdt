<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class TeachingModule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'learning_achievement_id',
        'teacher_id',
        'subject_id',
        'module_title',
        'semester',
        'academic_year_id',
        'institution',
        'phase_grade',
        'time_allocation',
        'cp_element',
        'initial_competency',
        'facilities_infrastructure',
        'learning_resources',
        'student_count',
        'student_characteristics',
        'learning_model',
        'learning_objectives_list',
        'meaningful_understanding',
        'trigger_questions',
        'learning_activities',
        'assessment',
        'enrichment_remedial',
        'teacher_reflection',
        'attachments',
        'file_path',
        'file_name',
        'file_size',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'learning_objectives_list' => 'array',
        'learning_activities' => 'array',
        'assessment' => 'array',
        'attachments' => 'array',
        'approved_at' => 'datetime',
    ];

    public function learningAchievement(): BelongsTo
    {
        return $this->belongsTo(LearningAchievement::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'submitted');
    }

    public function approve(int $userId): void
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $userId,
            'approved_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function reject(int $userId, string $reason): void
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $userId,
            'approved_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? Storage::url($this->file_path) : null;
    }

    protected static function booted(): void
    {
        static::deleting(function (TeachingModule $module) {
            if ($module->file_path && Storage::exists($module->file_path)) {
                Storage::delete($module->file_path);
            }
        });
    }
}
