<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SharedRoom extends Model
{
    protected $fillable = [
        'nama_ruang', 'kode_ruang', 'tipe_ruang',
        'kapasitas', 'fasilitas', 'is_shared', 'is_active', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'is_shared' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'shared_room_id');
    }

    // ─── Scopes ──────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeShared($query)
    {
        return $query->where('is_shared', true);
    }

    // ─── Helpers ─────────────────────────────────────────────────

    /**
     * Check if room is available at specific day and slot
     */
    public function isAvailableAt(int $academicYearId, string $hari, int $jamKe): bool
    {
        return !$this->schedules()
            ->where('academic_year_id', $academicYearId)
            ->where('hari', $hari)
            ->where('jam_ke', $jamKe)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get tipe ruang label
     */
    public function getTipeRuangLabelAttribute(): string
    {
        return match ($this->tipe_ruang) {
            'lab_komputer' => 'Lab Komputer',
            'bengkel' => 'Bengkel',
            'ruang_praktik' => 'Ruang Praktik',
            'aula' => 'Aula/Hall',
            'perpustakaan' => 'Perpustakaan',
            default => ucfirst(str_replace('_', ' ', $this->tipe_ruang ?? '-')),
        };
    }
}
