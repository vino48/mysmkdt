<?php

namespace App\Exports;

use App\Models\StudentAchievement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AchievementsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = StudentAchievement::with(['student.classRoom', 'verifier']);

        if (!empty($this->filters['jenis'])) {
            $query->where('jenis', $this->filters['jenis']);
        }

        if (!empty($this->filters['tingkat'])) {
            $query->where('tingkat', $this->filters['tingkat']);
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
            'Jenis',
            'Nama Prestasi',
            'Tingkat',
            'Peringkat',
            'Keterangan',
            'Diverifikasi Oleh',
        ];
    }

    public function map($achievement): array
    {
        return [
            $achievement->tanggal->format('d-m-Y'),
            $achievement->student->nis ?? '-',
            $achievement->student->nama_lengkap ?? '-',
            $achievement->student->classRoom->nama_kelas ?? '-',
            ucfirst(str_replace('_', ' ', $achievement->jenis)),
            $achievement->nama_prestasi,
            ucfirst($achievement->tingkat),
            $achievement->peringkat ?? '-',
            $achievement->keterangan ?? '-',
            $achievement->verifier->nama_lengkap ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'FEF3C7']]],
        ];
    }
}
