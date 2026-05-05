<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiCriteria extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'category',
        'weight',
        'max_score',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'weight' => 'integer',
        'max_score' => 'integer',
    ];

    public function scores(): HasMany
    {
        return $this->hasMany(TeacherKpiScore::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
