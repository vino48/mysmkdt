<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = [
        'tahun_ajaran', 'semester', 'tanggal_mulai',
        'tanggal_selesai', 'is_active', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_active' => 'boolean',
        ];
    }

    // ── Scopes ──
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Relationships ──
    
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // ── Helper Methods ──
    
    /**
     * Get full academic year label
     * Example: "2024/2025 - Semester 1 (Ganjil)"
     */
    public function getFullLabelAttribute(): string
    {
        $semesterLabel = $this->semester == 1 ? 'Ganjil' : 'Genap';
        return "{$this->tahun_ajaran} - Semester {$this->semester} ({$semesterLabel})";
    }

    /**
     * Check if this is odd semester (semester 1)
     */
    public function isOddSemester(): bool
    {
        return $this->semester == 1;
    }

    /**
     * Check if this is even semester (semester 2)
     */
    public function isEvenSemester(): bool
    {
        return $this->semester == 2;
    }

    /**
     * Activate this academic year/semester
     * Automatically deactivates other active periods
     */
    public function activate(): bool
    {
        \DB::transaction(function () {
            // Deactivate all other academic years
            self::where('id', '!=', $this->id)->update(['is_active' => false]);
            
            // Activate this one
            $this->update(['is_active' => true]);
        });

        return true;
    }

    /**
     * Get the next semester
     * If current is Semester 1, return Semester 2 of same year
     * If current is Semester 2, return Semester 1 of next year
     */
    public function getNextSemester(): ?self
    {
        if ($this->semester == 1) {
            // Next is Semester 2 of same year
            return self::where('tahun_ajaran', $this->tahun_ajaran)
                ->where('semester', 2)
                ->first();
        } else {
            // Next is Semester 1 of next year
            $nextYear = $this->getNextAcademicYear();
            return self::where('tahun_ajaran', $nextYear)
                ->where('semester', 1)
                ->first();
        }
    }

    /**
     * Get next academic year string
     * Example: "2024/2025" -> "2025/2026"
     */
    private function getNextAcademicYear(): string
    {
        $years = explode('/', $this->tahun_ajaran);
        $startYear = (int)$years[0] + 1;
        $endYear = (int)$years[1] + 1;
        return "{$startYear}/{$endYear}";
    }

    /**
     * Check if can be deleted
     * Cannot delete if has related data
     */
    public function canBeDeleted(): bool
    {
        return $this->schedules()->count() === 0;
    }
}
