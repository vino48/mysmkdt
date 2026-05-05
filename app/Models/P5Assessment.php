<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class P5Assessment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'class_id',
        'academic_year_id',
        'semester',
        'dimension',
        'achievement',
        'description',
        'assessed_by',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function assessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assessed_by');
    }

    public function getDimensionLabel(): string
    {
        return match ($this->dimension) {
            'beriman_bertaqwa' => 'Beriman, Bertaqwa kepada Tuhan YME, dan Berakhlak Mulia',
            'berkebinekaan_global' => 'Berkebinekaan Global',
            'gotong_royong' => 'Bergotong Royong',
            'mandiri' => 'Mandiri',
            'bernalar_kritis' => 'Bernalar Kritis',
            'kreatif' => 'Kreatif',
            default => $this->dimension,
        };
    }

    public function getAchievementLabel(): string
    {
        return match ($this->achievement) {
            'MB' => 'Mulai Berkembang',
            'BSH' => 'Berkembang Sesuai Harapan',
            'SB' => 'Sangat Berkembang',
            default => $this->achievement,
        };
    }
}
