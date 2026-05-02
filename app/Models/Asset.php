<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'kode_aset', 'nama_aset', 'category_id', 'merk', 'tipe',
        'tahun_perolehan', 'sumber_dana', 'harga_perolehan', 'jumlah', 'satuan',
        'lokasi', 'kondisi', 'status', 'keterangan', 'foto',
    ];

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function loans()
    {
        return $this->hasMany(AssetLoan::class);
    }

    public function maintenances()
    {
        return $this->hasMany(AssetMaintenance::class);
    }
}
