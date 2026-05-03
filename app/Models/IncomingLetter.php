<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class IncomingLetter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nomor_surat_masuk',
        'asal_surat',
        'tanggal_surat',
        'tanggal_diterima',
        'perihal',
        'sifat',
        'lampiran',
        'file_scan',
        'nomor_agenda',
        'status',
        'diterima_oleh',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_diterima' => 'date',
        ];
    }

    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterima_oleh');
    }

    public function dispositions(): HasMany
    {
        return $this->hasMany(LetterDisposition::class);
    }

    public function agendaEntry(): HasOne
    {
        return $this->hasOne(LetterAgenda::class, 'incoming_letter_id');
    }
}
