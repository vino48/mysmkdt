<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_tamu',
        'instansi',
        'no_hp',
        'keperluan',
        'menemui_user_id',
        'menemui_nama',
        'jam_masuk',
        'jam_keluar',
        'foto_tamu',
        'kartu_identitas',
        'catatan',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'jam_masuk' => 'datetime',
            'jam_keluar' => 'datetime',
        ];
    }

    public function menemui(): BelongsTo
    {
        return $this->belongsTo(User::class, 'menemui_user_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
