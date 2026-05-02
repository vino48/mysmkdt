<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Letter extends Model
{
    protected $fillable = [
        'nomor_surat', 'jenis', 'student_id', 'issued_by',
        'tanggal_terbit', 'keperluan', 'keterangan',
    ];

    protected function casts(): array
    {
        return ['tanggal_terbit' => 'date'];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public static function generateNomor(string $jenis): string
    {
        $prefix = match($jenis) {
            'keterangan_aktif' => 'SKA',
            'keterangan_lulus' => 'SKL',
            'izin' => 'SIZ',
            'pindah' => 'SPD',
            default => 'SRT',
        };
        $count = self::whereYear('tanggal_terbit', now()->year)->count() + 1;
        return sprintf('%s/%03d/SMK-DT/%s', $prefix, $count, now()->format('m/Y'));
    }
}
