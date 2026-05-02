<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'judul', 'deskripsi', 'kategori', 'tanggal_mulai', 'tanggal_selesai',
        'lokasi', 'penyelenggara', 'peserta_target', 'anggaran', 'status',
        'dokumentasi', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'anggaran' => 'decimal:2',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
