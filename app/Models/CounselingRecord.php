<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselingRecord extends Model
{
    protected $fillable = [
        'student_id', 'counselor_id', 'tanggal', 'jenis_bimbingan',
        'permasalahan', 'solusi', 'tindak_lanjut', 'status', 'is_confidential',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_confidential' => 'boolean',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_id');
    }
}
