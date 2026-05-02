<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'judul', 'konten', 'kategori', 'prioritas',
        'author_id', 'tanggal_publish', 'tanggal_expired', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_publish' => 'date',
            'tanggal_expired' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('tanggal_publish', '<=', now())
            ->where(function ($q) {
                $q->whereNull('tanggal_expired')->orWhere('tanggal_expired', '>=', now());
            });
    }
}
