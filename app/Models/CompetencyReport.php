<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompetencyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'competency_skill_id',
        'academic_year_id',
        'semester',
        'element_name',
        'achievement_status',
        'completion_date',
        'notes',
    ];

    protected $casts = [
        'completion_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function competencySkill(): BelongsTo
    {
        return $this->belongsTo(CompetencySkill::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function markAsCompleted(): void
    {
        $this->update([
            'achievement_status' => 'selesai',
            'completion_date' => now(),
        ]);
    }
}
