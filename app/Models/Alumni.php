<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';

    protected $fillable = [
        'nama_lengkap', 'nis', 'nisn', 'tahun_lulus', 'jurusan',
        'no_hp', 'email', 'status_setelah_lulus', 'institusi',
        'jabatan', 'alamat', 'testimoni',
    ];
}
