<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentType extends Model
{
    protected $fillable = ['kode', 'nama', 'nominal', 'periode', 'deskripsi', 'is_active'];

    protected function casts(): array
    {
        return ['nominal' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
