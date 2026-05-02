<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class StudentsExport implements FromQuery, WithHeadings, WithMapping, WithTitle
{
    protected $classId;

    public function __construct($classId = null)
    {
        $this->classId = $classId;
    }

    public function query()
    {
        $query = Student::with('classRoom')->where('status', 'aktif');

        if ($this->classId) {
            $query->where('class_id', $this->classId);
        }

        return $query->orderBy('nama_lengkap');
    }

    public function headings(): array
    {
        return [
            'NIS', 'NISN', 'Nama Lengkap', 'Jenis Kelamin', 'Kelas',
            'Tempat Lahir', 'Tanggal Lahir', 'Agama',
            'Nama Ayah', 'Nama Ibu', 'No HP Ortu', 'Tahun Masuk', 'Status',
        ];
    }

    public function map($student): array
    {
        return [
            $student->nis,
            $student->nisn ?? '-',
            $student->nama_lengkap,
            $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
            $student->classRoom->nama_kelas ?? '-',
            $student->tempat_lahir ?? '-',
            $student->tanggal_lahir?->format('d/m/Y') ?? '-',
            $student->agama ?? '-',
            $student->nama_ayah ?? '-',
            $student->nama_ibu ?? '-',
            $student->no_hp_ortu ?? '-',
            $student->tahun_masuk,
            $student->status,
        ];
    }

    public function title(): string
    {
        return 'Data Siswa';
    }
}
