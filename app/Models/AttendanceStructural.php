<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceStructural extends Model
{
    protected $table = 'attendance_structural';

    protected $fillable = [
        'user_id', 'tanggal', 'jam_masuk', 'jam_keluar', 'status',
        'keterangan', 'latitude_masuk', 'longitude_masuk',
        'latitude_keluar', 'longitude_keluar', 'foto_masuk', 'foto_keluar',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
