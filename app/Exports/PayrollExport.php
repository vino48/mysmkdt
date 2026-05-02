<?php

namespace App\Exports;

use App\Models\PayrollRecord;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PayrollExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $periode;

    public function __construct($periode)
    {
        $this->periode = $periode;
    }

    public function collection()
    {
        return PayrollRecord::with('user')
            ->where('periode', $this->periode)
            ->orderBy('user_id')
            ->get();
    }

    public function headings(): array
    {
        return ['NIP', 'Nama Pegawai', 'Jabatan', 'Gaji Pokok', 'Total Tunjangan', 'Total Potongan', 'Gaji Bersih', 'Status', 'Tgl Bayar'];
    }

    public function map($record): array
    {
        return [
            $record->user->nip ?? '-',
            $record->user->nama_lengkap ?? '-',
            $record->user->jabatan ?? '-',
            number_format($record->gaji_pokok, 0, ',', '.'),
            number_format($record->total_tunjangan, 0, ',', '.'),
            number_format($record->total_potongan, 0, ',', '.'),
            number_format($record->gaji_bersih, 0, ',', '.'),
            ucfirst($record->status),
            $record->tanggal_bayar?->format('d/m/Y') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 11]]];
    }
}
