<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PklReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'academic_year_id',
        'company_name',
        'company_address',
        'start_date',
        'end_date',
        'duration_days',
        'score',
        'grade',
        'description',
        'supervisor_notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'score' => 'decimal:2',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function calculateDuration(): void
    {
        if ($this->start_date && $this->end_date) {
            $this->duration_days = $this->start_date->diffInDays($this->end_date);
            $this->save();
        }
    }
}
