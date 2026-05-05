<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KktpSetting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'subject_id',
        'grade_level',
        'semester',
        'academic_year_id',
        'grade_a_min',
        'grade_a_max',
        'grade_b_min',
        'grade_b_max',
        'grade_c_min',
        'grade_c_max',
        'grade_d_max',
        'daily_score_weight',
        'quiz_score_weight',
        'midterm_weight',
        'final_weight',
        'min_daily_scores',
        'min_quiz_scores',
        'remedial_threshold',
        'enrichment_threshold',
        'meeting_date',
        'meeting_notes',
        'established_by',
        'established_date',
    ];

    protected $casts = [
        'meeting_date' => 'date',
        'established_date' => 'date',
        'daily_score_weight' => 'decimal:2',
        'quiz_score_weight' => 'decimal:2',
        'midterm_weight' => 'decimal:2',
        'final_weight' => 'decimal:2',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function establishedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'established_by');
    }

    public function getGradePredicat(float $score): string
    {
        if ($score >= $this->grade_a_min && $score <= $this->grade_a_max) {
            return 'A';
        } elseif ($score >= $this->grade_b_min && $score <= $this->grade_b_max) {
            return 'B';
        } elseif ($score >= $this->grade_c_min && $score <= $this->grade_c_max) {
            return 'C';
        } else {
            return 'D';
        }
    }

    public function getGradeDescription(string $predicate): string
    {
        return match ($predicate) {
            'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            'D' => 'Kurang',
            default => '-',
        };
    }

    public function needsRemedial(float $score): bool
    {
        return $score < $this->remedial_threshold;
    }

    public function needsEnrichment(float $score): bool
    {
        return $score >= $this->enrichment_threshold;
    }

    public function calculateFinalScore(
        float $avgDaily,
        float $avgQuiz,
        float $midterm,
        float $final
    ): float {
        return round(
            ($avgDaily * $this->daily_score_weight / 100) +
            ($avgQuiz * $this->quiz_score_weight / 100) +
            ($midterm * $this->midterm_weight / 100) +
            ($final * $this->final_weight / 100),
            2
        );
    }
}
