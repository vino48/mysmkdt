<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaldoRekening extends Model
{
    protected $table = 'saldo_rekening';

    protected $fillable = [
        'nama_rekening', 'sumber_dana', 'no_rekening', 'bank',
        'saldo_awal', 'saldo_akhir', 'tahun_anggaran', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'saldo_awal' => 'decimal:2',
            'saldo_akhir' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
