<?php

namespace App\Exports;

use App\Models\StudentViolation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ViolationsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = StudentViolation::with(['student.classRoom', 'reporter']);

        if (!empty($this->filters['kategori'])) {
            $query->where('kategori', $this->filters['kategori']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderByDesc('tanggal')->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Kategori',
            'Pelanggaran',
            'Poin',
            'Sanksi',
            'Tindak Lanjut',
            'Status',
            'Dilaporkan Oleh',
        ];
    }

    public function map($violation): array
    {
        return [
            $violation->tanggal->format('d-m-Y'),
            $violation->student->nis ?? '-',
            $violation->student->nama_lengkap ?? '-',
            $violation->student->classRoom->nama_kelas ?? '-',
            ucfirst($violation->kategori),
            $violation->pelanggaran,
            $violation->poin,
            $violation->sanksi ?? '-',
            $violation->tindak_lanjut ?? '-',
            ucfirst($violation->status),
            $violation->reporter->nama_lengkap ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FEE2E2']]],
        ];
    }
}
