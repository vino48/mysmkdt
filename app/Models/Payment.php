<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'student_id', 'payment_type_id', 'bulan', 'nominal',
        'jumlah_bayar', 'status', 'tanggal_bayar', 'metode_bayar',
        'bukti_bayar', 'keterangan', 'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'jumlah_bayar' => 'decimal:2',
            'tanggal_bayar' => 'date',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
