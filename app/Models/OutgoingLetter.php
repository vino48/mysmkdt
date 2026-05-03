<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class OutgoingLetter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nomor_surat',
        'kode_klasifikasi',
        'template_id',
        'perihal',
        'isi_surat',
        'tanggal_surat',
        'tujuan',
        'lampiran',
        'sifat',
        'status',
        'penandatangan_id',
        'jabatan_penandatangan',
        'file_ttd',
        'qr_code',
        'student_id',
        'user_id_terkait',
        'file_pdf',
        'created_by',
        'printed_at',
        'print_count',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'printed_at' => 'datetime',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(LetterTemplate::class, 'template_id');
    }

    public function penandatangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penandatangan_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function agendaEntry(): HasOne
    {
        return $this->hasOne(LetterAgenda::class, 'outgoing_letter_id');
    }
}
