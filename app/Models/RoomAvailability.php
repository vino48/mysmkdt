<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomAvailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_name',
        'room_code',
        'room_type',
        'capacity',
        'facilities',
        'is_available',
        'notes',
    ];

    protected $casts = [
        'facilities' => 'array',
        'is_available' => 'boolean',
    ];

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('room_type', $type);
    }

    public function hasFacility(string $facility): bool
    {
        return in_array($facility, $this->facilities ?? []);
    }
}
