<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssetMaintenance extends Model
{
    protected $fillable = [
        'asset_id', 'tanggal_lapor', 'tanggal_selesai', 'jenis',
        'deskripsi_kerusakan', 'tindakan', 'biaya', 'vendor',
        'status', 'reported_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lapor' => 'date',
            'tanggal_selesai' => 'date',
            'biaya' => 'decimal:2',
        ];
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
