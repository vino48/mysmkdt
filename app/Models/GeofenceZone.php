<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeofenceZone extends Model
{
    protected $fillable = [
        'nama_zona', 'deskripsi', 'polygon_coordinates', 'warna', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'polygon_coordinates' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if a point (lat, lng) is inside this polygon zone
     * Uses ray-casting algorithm
     */
    public function containsPoint(float $lat, float $lng): bool
    {
        $polygon = $this->polygon_coordinates;
        if (!$polygon || count($polygon) < 3) return false;

        $n = count($polygon);
        $inside = false;

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $polygon[$i][0]; $yi = $polygon[$i][1];
            $xj = $polygon[$j][0]; $yj = $polygon[$j][1];

            $intersect = (($yi > $lng) != ($yj > $lng))
                && ($lat < ($xj - $xi) * ($lng - $yi) / ($yj - $yi) + $xi);

            if ($intersect) $inside = !$inside;
        }

        return $inside;
    }
}
