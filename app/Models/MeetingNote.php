<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_rapat',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'tempat',
        'pimpinan_rapat',
        'agenda',
        'pembahasan',
        'keputusan',
        'peserta',
        'file_notulen',
        'file_daftar_hadir',
        'notulis_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'peserta' => 'array',
        ];
    }

    public function notulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'notulis_id');
    }
}
