<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleImportHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year_id',
        'semester',
        'file_name',
        'file_path',
        'total_rows',
        'success_count',
        'failed_count',
        'errors',
        'status',
        'imported_by',
        'imported_at',
    ];

    protected $casts = [
        'errors' => 'array',
        'imported_at' => 'datetime',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function importer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'imported_by');
    }

    public function getSuccessRate(): float
    {
        if ($this->total_rows == 0) {
            return 0;
        }

        return round(($this->success_count / $this->total_rows) * 100, 2);
    }
}
