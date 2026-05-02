<?php

namespace App\Exports;

use App\Models\StudentAttendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentAttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = StudentAttendance::with(['student.classRoom']);

        if (!empty($this->filters['tanggal'])) {
            $query->where('tanggal', $this->filters['tanggal']);
        }
        if (!empty($this->filters['class_id'])) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $this->filters['class_id']));
        }

        return $query->orderBy('tanggal', 'desc')->orderBy('student_id')->get();
    }

    public function headings(): array
    {
        return ['Tanggal', 'NIS', 'Nama Siswa', 'Kelas', 'Status', 'Keterangan'];
    }

    public function map($attendance): array
    {
        return [
            $attendance->tanggal->format('d/m/Y'),
            $attendance->student->nis ?? '-',
            $attendance->student->nama_lengkap ?? '-',
            $attendance->student->classRoom->nama_kelas ?? '-',
            ucfirst($attendance->status),
            $attendance->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [1 => ['font' => ['bold' => true, 'size' => 11]]];
    }
}
