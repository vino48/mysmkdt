<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BkAppointment extends Model
{
    protected $fillable = [
        'student_id', 'counselor_id', 'tanggal', 'jam', 'keperluan',
        'status', 'catatan_counselor', 'requested_by',
    ];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function counselor() { return $this->belongsTo(User::class, 'counselor_id'); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
}
