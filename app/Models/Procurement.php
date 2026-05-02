<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procurement extends Model
{
    protected $fillable = [
        'nomor_pengajuan', 'nama_barang', 'jumlah', 'satuan',
        'estimasi_harga', 'harga_aktual', 'sumber_dana', 'prioritas',
        'status', 'alasan', 'catatan_approval', 'requested_by',
        'approved_by', 'tanggal_pengajuan', 'tanggal_approval', 'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_approval' => 'date',
            'tanggal_selesai' => 'date',
            'estimasi_harga' => 'decimal:2',
            'harga_aktual' => 'decimal:2',
        ];
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
