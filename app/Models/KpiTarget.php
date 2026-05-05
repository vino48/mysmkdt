<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiTarget extends Model
{
    protected $fillable = [
        'academic_year_id',
        'semester',
        'category',
        'target_score',
        'description',
    ];

    protected $casts = [
        'target_score' => 'integer',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function scopeBySemester($query, int $academicYearId, string $semester)
    {
        return $query->where('academic_year_id', $academicYearId)
                     ->where('semester', $semester);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
