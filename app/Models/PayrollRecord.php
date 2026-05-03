<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRecord extends Model
{
    protected $fillable = [
        'user_id', 'periode', 'gaji_pokok',
        'beban_jam_mengajar', 'tarif_per_jam', 'total_honor_mengajar',
        'hari_hadir', 'hari_kerja',
        'tunjangan', 'potongan',
        'total_tunjangan', 'total_potongan', 'gaji_bersih',
        'status', 'tanggal_bayar',
    ];

    protected function casts(): array
    {
        return [
            'gaji_pokok' => 'decimal:2',
            'total_tunjangan' => 'decimal:2',
            'total_potongan' => 'decimal:2',
            'gaji_bersih' => 'decimal:2',
            'tunjangan' => 'array',
            'potongan' => 'array',
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
