<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkServicePlan extends Model
{
    protected $fillable = [
        'judul', 'semester', 'tahun_ajaran', 'jenis_layanan', 'bidang',
        'tujuan', 'materi', 'metode', 'sasaran', 'rencana_evaluasi',
        'status', 'counselor_id',
    ];

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }
}
