<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeachersExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return User::with('competencySkill')->orderBy('nama_lengkap')->get();
    }

    public function headings(): array
    {
        return [
            'NIP',
            'Nama Lengkap',
            'Email',
            'No. HP',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'Kompetensi Keahlian',
            'Status',
        ];
    }

    public function map($teacher): array
    {
        return [
            $teacher->nip ?? '-',
            $teacher->nama_lengkap,
            $teacher->email,
            $teacher->no_hp ?? '-',
            $teacher->jenis_kelamin ?? '-',
            $teacher->tempat_lahir ?? '-',
            $teacher->tanggal_lahir ? $teacher->tanggal_lahir->format('d-m-Y') : '-',
            $teacher->alamat ?? '-',
            $teacher->competencySkill->nama_kompetensi ?? '-',
            'Aktif',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E5E7EB']]],
        ];
    }
}
