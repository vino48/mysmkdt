<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollComponent extends Model
{
    protected $fillable = [
        'kode_komponen', 'nama_komponen', 'jenis',
        'nominal_default', 'is_taxable', 'is_active', 'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'nominal_default' => 'decimal:2',
            'is_taxable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
