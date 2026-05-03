<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rkas extends Model
{
    protected $table = 'rkas';

    protected $fillable = [
        'kode_rkas', 'nama_kegiatan', 'program', 'komponen', 'sub_komponen',
        'sumber_dana', 'tahun_anggaran', 'semester', 'anggaran', 'realisasi',
        'sisa', 'status', 'keterangan', 'created_by', 'approved_by', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'anggaran' => 'decimal:2',
            'realisasi' => 'decimal:2',
            'sisa' => 'decimal:2',
            'approved_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(KasUmum::class, 'rkas_id');
    }

    public function hitungRealisasi(): void
    {
        $this->realisasi = $this->transaksi()->where('jenis', 'keluar')->where('status', 'posted')->sum('jumlah');
        $this->sisa = $this->anggaran - $this->realisasi;
        $this->save();
    }

    public function persentaseRealisasi(): float
    {
        return $this->anggaran > 0 ? round(($this->realisasi / $this->anggaran) * 100, 1) : 0;
    }
}
