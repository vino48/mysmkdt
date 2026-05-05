<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'class_id',
        'academic_year_id',
        'semester',
        'exam_type',
        'score',
        'cbt_exam_id',
        'exam_date',
        'cbt_metadata',
        'synced_at',
        'synced_by',
        'is_locked',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'exam_date' => 'datetime',
        'cbt_metadata' => 'array',
        'synced_at' => 'datetime',
        'is_locked' => 'boolean',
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

    public function syncedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'synced_by');
    }

    public function scopeUts($query)
    {
        return $query->where('exam_type', 'uts');
    }

    public function scopeUas($query)
    {
        return $query->where('exam_type', 'uas');
    }

    public function isEditable(): bool
    {
        return !$this->is_locked;
    }
}
