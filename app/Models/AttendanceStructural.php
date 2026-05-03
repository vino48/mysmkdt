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
        'geofence_zone_id_masuk', 'geofence_zone_id_keluar',
        'is_inside_zone_masuk', 'is_inside_zone_keluar', 'device_info',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_inside_zone_masuk' => 'boolean',
            'is_inside_zone_keluar' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function geofenceZoneMasuk()
    {
        return $this->belongsTo(GeofenceZone::class, 'geofence_zone_id_masuk');
    }

    public function geofenceZoneKeluar()
    {
        return $this->belongsTo(GeofenceZone::class, 'geofence_zone_id_keluar');
    }
}
