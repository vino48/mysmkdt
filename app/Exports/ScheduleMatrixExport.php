<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ScheduleMatrixExport implements FromArray, WithHeadings, WithStyles, WithTitle
{
    protected array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function title(): string
    {
        return 'Jadwal Pelajaran';
    }

    public function headings(): array
    {
        $headings = ['HARI', 'JAM', 'DURASI'];

        foreach ($this->data['classes'] as $class) {
            $headings[] = $class->nama_kelas;
        }

        return $headings;
    }

    public function array(): array
    {
        $rows = [];

        foreach ($this->data['matrix'] as $row) {
            $excelRow = [
                $row['hari'],
                $row['jam_ke'],
                $row['durasi'],
            ];

            foreach ($this->data['classes'] as $class) {
                $cellData = $row['kelas'][$class->id] ?? null;

                if ($row['is_special']) {
                    $excelRow[] = $row['special_label'];
                } elseif ($cellData && $cellData['kode_guru']) {
                    $excelRow[] = $cellData['kode_guru'];
                } else {
                    $excelRow[] = '';
                }
            }

            $rows[] = $excelRow;
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastCol = chr(67 + count($this->data['classes'])); // C + jumlah kelas
        $lastRow = count($this->data['matrix']) + 1; // +1 for header

        return [
            // Header row bold
            1 => [
                'font' => ['bold' => true, 'size' => 9],
                'alignment' => ['horizontal' => 'center'],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => 'D9E1F2'],
                ],
            ],
            // All cells
            "A1:{$lastCol}{$lastRow}" => [
                'font' => ['size' => 8],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                'borders' => [
                    'allBorders' => ['borderStyle' => 'thin'],
                ],
            ],
            // Hari column left-aligned
            'A' => ['alignment' => ['horizontal' => 'left']],
        ];
    }
}
