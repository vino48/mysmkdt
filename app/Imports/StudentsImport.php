<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\ClassRoom;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class StudentsImport implements ToCollection, WithHeadingRow
{
    protected $imported = 0;
    protected $skipped = 0;

    /**
     * Expected columns:
     * nis | nisn | nama_lengkap | jenis_kelamin | kelas | tempat_lahir | tanggal_lahir | agama | nama_ayah | nama_ibu | no_hp_ortu | tahun_masuk
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['nis']) || empty($row['nama_lengkap'])) {
                $this->skipped++;
                continue;
            }

            $class = null;
            if (!empty($row['kelas'])) {
                $class = ClassRoom::where('nama_kelas', trim($row['kelas']))->first();
            }

            Student::firstOrCreate(
                ['nis' => trim($row['nis'])],
                [
                    'external_id' => 'IMPORT-' . trim($row['nis']),
                    'nisn' => $row['nisn'] ?? null,
                    'nama_lengkap' => trim($row['nama_lengkap']),
                    'jenis_kelamin' => strtoupper(substr($row['jenis_kelamin'] ?? 'L', 0, 1)),
                    'class_id' => $class?->id,
                    'tempat_lahir' => $row['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
                    'agama' => $row['agama'] ?? 'Islam',
                    'nama_ayah' => $row['nama_ayah'] ?? null,
                    'nama_ibu' => $row['nama_ibu'] ?? null,
                    'no_hp_ortu' => $row['no_hp_ortu'] ?? null,
                    'tahun_masuk' => $row['tahun_masuk'] ?? date('Y'),
                    'status' => 'aktif',
                    'sync_status' => 'imported',
                ]
            );
            $this->imported++;
        }
    }

    public function getImported(): int { return $this->imported; }
    public function getSkipped(): int { return $this->skipped; }
}
