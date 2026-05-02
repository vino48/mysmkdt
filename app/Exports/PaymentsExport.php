<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaymentsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Payment::with(['student.classRoom', 'paymentType']);

        if (!empty($this->filters['bulan'])) {
            $query->where('bulan', $this->filters['bulan']);
        }
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }
        if (!empty($this->filters['class_id'])) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $this->filters['class_id']));
        }

        return $query->orderBy('bulan', 'desc')->get();
    }

    public function headings(): array
    {
        return ['Bulan', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis', 'Nominal', 'Terbayar', 'Sisa', 'Status', 'Tgl Bayar', 'Metode'];
    }

    public function map($payment): array
    {
        return [
            $payment->bulan,
            $payment->student->nis ?? '-',
            $payment->student->nama_lengkap ?? '-',
            $payment->student->classRoom->nama_kelas ?? '-',
            $payment->paymentType->nama ?? '-',
            number_format($payment->nominal, 0, ',', '.'),
            number_format($payment->jumlah_bayar, 0, ',', '.'),
            number_format($payment->nominal - $payment->jumlah_bayar, 0, ',', '.'),
            ucfirst(str_replace('_', ' ', $payment->status)),
            $payment->tanggal_bayar?->format('d/m/Y') ?? '-',
            $payment->metode_bayar ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 11]]];
    }
}
