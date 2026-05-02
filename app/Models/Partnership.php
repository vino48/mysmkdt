<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partnership extends Model
{
    protected $fillable = [
        'nama_mitra', 'jenis', 'bidang_kerjasama', 'nomor_mou',
        'tanggal_mulai', 'tanggal_berakhir', 'deskripsi',
        'pic_mitra', 'kontak_mitra', 'pic_sekolah', 'status', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
