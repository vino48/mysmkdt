<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterDisposition extends Model
{
    use HasFactory;

    protected $fillable = [
        'incoming_letter_id',
        'dari_user_id',
        'kepada_user_id',
        'instruksi',
        'prioritas',
        'status',
        'catatan_tindak_lanjut',
        'dibaca_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'dibaca_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function incomingLetter(): BelongsTo
    {
        return $this->belongsTo(IncomingLetter::class);
    }

    public function dariUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dari_user_id');
    }

    public function kepadaUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kepada_user_id');
    }
}
