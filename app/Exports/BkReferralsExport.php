<?php

namespace App\Exports;

use App\Models\BkReferral;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BkReferralsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = BkReferral::with(['student.classRoom', 'counselor']);

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderByDesc('tanggal_rujuk')->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Tanggal Rujuk', 'NIS', 'Nama Siswa', 'Kelas',
            'Tujuan Rujukan', 'Nama Tujuan', 'Kontak',
            'Alasan Rujukan', 'Status', 'Hasil Rujukan', 'Konselor',
        ];
    }

    public function map($referral): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $referral->tanggal_rujuk->format('d/m/Y'),
            $referral->student->nis ?? '-',
            $referral->student->nama_lengkap ?? '-',
            $referral->student->classRoom->nama_kelas ?? '-',
            ucfirst(str_replace('_', ' ', $referral->tujuan_rujukan)),
            $referral->nama_tujuan,
            $referral->kontak_tujuan ?? '-',
            $referral->alasan_rujukan,
            ucfirst($referral->status),
            $referral->hasil_rujukan ?? '-',
            $referral->counselor->nama_lengkap ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11]],
        ];
    }
}
