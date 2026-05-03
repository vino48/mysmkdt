<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KasUmum extends Model
{
    protected $table = 'kas_umum';

    protected $fillable = [
        'kode_transaksi', 'tanggal', 'jenis', 'uraian', 'kategori',
        'sumber_dana', 'rkas_id', 'jumlah', 'saldo', 'bukti_transaksi',
        'no_bukti', 'keterangan', 'recorded_by', 'verified_by', 'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'decimal:2',
            'saldo' => 'decimal:2',
        ];
    }

    public function rkas(): BelongsTo
    {
        return $this->belongsTo(Rkas::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public static function generateKode(): string
    {
        $count = self::whereYear('tanggal', now()->year)->count() + 1;
        return 'BKU-' . now()->format('Ym') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public static function hitungSaldo(): float
    {
        $masuk = self::where('jenis', 'masuk')->where('status', 'posted')->sum('jumlah');
        $keluar = self::where('jenis', 'keluar')->where('status', 'posted')->sum('jumlah');
        return $masuk - $keluar;
    }
}
