<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinalScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'class_id',
        'academic_year_id',
        'semester',
        'kktp_setting_id',
        'avg_daily_score',
        'avg_quiz_score',
        'midterm_score',
        'final_exam_score',
        'final_score',
        'predicate',
        'description',
        'needs_remedial',
        'needs_enrichment',
        'is_locked',
        'locked_at',
        'locked_by',
    ];

    protected $casts = [
        'avg_daily_score' => 'decimal:2',
        'avg_quiz_score' => 'decimal:2',
        'midterm_score' => 'decimal:2',
        'final_exam_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'needs_remedial' => 'boolean',
        'needs_enrichment' => 'boolean',
        'is_locked' => 'boolean',
        'locked_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function kktpSetting(): BelongsTo
    {
        return $this->belongsTo(KktpSetting::class);
    }

    public function lockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    public function lock(int $userId): void
    {
        $this->update([
            'is_locked' => true,
            'locked_at' => now(),
            'locked_by' => $userId,
        ]);
    }

    public function unlock(): void
    {
        $this->update([
            'is_locked' => false,
            'locked_at' => null,
            'locked_by' => null,
        ]);
    }

    public function isEditable(): bool
    {
        return !$this->is_locked;
    }
}
