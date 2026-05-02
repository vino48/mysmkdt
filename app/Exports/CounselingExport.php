<?php

namespace App\Exports;

use App\Models\CounselingRecord;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CounselingExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = CounselingRecord::with(['student.classRoom', 'counselor']);

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderByDesc('tanggal')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Jenis', 'Permasalahan', 'Solusi', 'Tindak Lanjut', 'Status', 'Konselor'];
    }

    public function map($record): array
    {
        return [
            $record->tanggal->format('d/m/Y'),
            $record->student->nis ?? '-',
            $record->student->nama_lengkap ?? '-',
            $record->student->classRoom->nama_kelas ?? '-',
            ucfirst(str_replace('_', ' ', $record->jenis_bimbingan)),
            $record->permasalahan,
            $record->solusi,
            $record->tindak_lanjut,
            ucfirst(str_replace('_', ' ', $record->status)),
            $record->counselor->nama_lengkap ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 11]]];
    }
}
