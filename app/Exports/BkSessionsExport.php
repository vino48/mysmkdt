<?php

namespace App\Exports;

use App\Models\BkSession;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BkSessionsExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = BkSession::with(['student.classRoom', 'counselor']);

        if (!empty($this->filters['jenis'])) {
            $query->where('jenis', $this->filters['jenis']);
        }
        if (!empty($this->filters['bidang'])) {
            $query->where('bidang', $this->filters['bidang']);
        }
        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->orderByDesc('tanggal')->get();
    }

    public function headings(): array
    {
        return [
            'No', 'Tanggal', 'Jam', 'NIS', 'Nama Siswa', 'Kelas',
            'Jenis', 'Bidang', 'Permasalahan', 'Penanganan',
            'Hasil', 'Tindak Lanjut', 'Status', 'Konselor',
        ];
    }

    public function map($session): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $session->tanggal->format('d/m/Y'),
            ($session->jam_mulai ?? '-') . ' - ' . ($session->jam_selesai ?? '-'),
            $session->student->nis ?? '-',
            $session->student->nama_lengkap ?? '-',
            $session->student->classRoom->nama_kelas ?? '-',
            ucfirst(str_replace('_', ' ', $session->jenis)),
            ucfirst($session->bidang),
            $session->permasalahan,
            $session->penanganan ?? '-',
            $session->hasil ?? '-',
            $session->tindak_lanjut ?? '-',
            ucfirst($session->status),
            $session->counselor->nama_lengkap ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 11]],
        ];
    }
}
