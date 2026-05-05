<?php

namespace App\Modules\MasterData\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\CompetencySkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class StudentSyncController extends Controller
{
    /**
     * Sync students from Yayasan API
     * 
     * API Response Format:
     * {
     *   "responseCode": 200,
     *   "responseMessage": "Success",
     *   "data": [ { "idperson": "220395", "nama": "...", ... } ]
     * }
     */
    public function sync(Request $request)
    {
        $request->validate([
            'api_url' => 'required|url',
        ]);

        try {
            $response = Http::timeout(60)->get($request->api_url);

            if (!$response->successful()) {
                return back()->with('error', 'Gagal mengambil data dari API Yayasan. HTTP Status: ' . $response->status());
            }

            $json = $response->json();

            // Handle wrapped response: { responseCode, responseMessage, data: [...] }
            if (isset($json['responseCode']) && isset($json['data'])) {
                if ($json['responseCode'] !== 200) {
                    return back()->with('error', 'API Error: ' . ($json['responseMessage'] ?? 'Unknown'));
                }
                $students = $json['data'];
            } elseif (is_array($json) && isset($json[0]['idperson'])) {
                // Direct array format
                $students = $json;
            } else {
                return back()->with('error', 'Format response API tidak dikenali. Pastikan ada field "data" atau array langsung.');
            }

            $synced = 0;
            $created = 0;
            $updated = 0;
            $classesCreated = 0;

            foreach ($students as $api) {
                $idPerson = $api['idperson'] ?? null;
                if (!$idPerson) continue;

                // ── Auto-create class from KelasFormal ──
                $className = trim($api['KelasFormal'] ?? '');
                $classId = null;

                if ($className) {
                    $class = ClassRoom::where('nama_kelas', $className)->first();

                    if (!$class) {
                        // Parse class name: "X BD 1", "XI TKJ 2", "XII RPL 1"
                        $tingkat = 10;
                        $jurusanCode = $className;
                        $nomorKelas = 1;

                        if (preg_match('/^(X{1,3}I{0,2})\s+(.+)\s+(\d+)$/i', $className, $m)) {
                            $romawi = strtoupper($m[1]);
                            $jurusanCode = strtoupper(trim($m[2]));
                            $nomorKelas = (int)$m[3];
                            // Convert roman to integer
                            $tingkat = match($romawi) {
                                'X' => 10, 'XI' => 11, 'XII' => 12, default => 10,
                            };
                        }

                        // Find or create competency skill
                        $skill = CompetencySkill::where('kode_kompetensi', $jurusanCode)->first();
                        if (!$skill) {
                            $skill = CompetencySkill::create([
                                'kode_kompetensi' => $jurusanCode,
                                'nama_kompetensi' => $jurusanCode,
                                'is_active' => true,
                            ]);
                        }

                        // Get active academic year or default
                        $tahunAjaran = \App\Models\AcademicYear::where('is_active', true)->value('tahun_ajaran') ?? date('Y') . '/' . (date('Y') + 1);

                        $class = ClassRoom::create([
                            'nama_kelas' => $className,
                            'tingkat' => $tingkat,
                            'nomor_kelas' => $nomorKelas,
                            'competency_skill_id' => $skill->id,
                            'tahun_ajaran' => $tahunAjaran,
                            'is_active' => true,
                        ]);
                        $classesCreated++;
                    }

                    $classId = $class->id;
                }

                // ── Determine santri status ──
                $asrama = $api['AsramaPondok'] ?? '';
                $isSantri = !empty($asrama) && $asrama !== '-' && $asrama !== '';

                // ── Map API → DB ──
                $studentData = [
                    'nama_lengkap' => trim($api['nama'] ?? 'Unknown'),
                    'jenis_kelamin' => ($api['gender'] ?? 'L') === 'P' ? 'P' : 'L',
                    'tempat_lahir' => $this->cleanEmpty($api['lahirtempat'] ?? null),
                    'tanggal_lahir' => $this->parseDate($api['lahirtanggal'] ?? null),
                    'no_hp_ortu' => $this->cleanEmpty($api['phone'] ?? null),
                    'class_id' => $classId,
                    'id_kelas_formal' => $this->cleanEmpty($api['idkelasFormal'] ?? null),
                    // Pesantren
                    'is_santri' => $isSantri,
                    'nama_asrama' => $isSantri ? $asrama : null,
                    'nomor_kamar' => $this->cleanEmpty($api['KamarPondok'] ?? null),
                    'id_kelas_pondok' => $this->cleanEmpty($api['idkelasPondok'] ?? null),
                    // Diniyah
                    'tingkat_diniyah' => $this->cleanEmpty($api['TingkatDiniyah'] ?? null),
                    'id_kelas_diniyah' => $this->cleanEmpty($api['idkelasDiniyah'] ?? null),
                    'kelas_diniyah' => $this->cleanEmpty($api['KelasDiniyah'] ?? null),
                    // Status
                    'status' => ($api['siswa_status'] ?? '1') == '1' ? 'aktif' : 'non-aktif',
                    'last_synced_at' => now(),
                    'sync_status' => 'synced',
                ];

                // ── Upsert by external_id (idperson = ID Yayasan) ──
                $existing = Student::withTrashed()->where('external_id', $idPerson)->first();

                if ($existing) {
                    if ($existing->trashed()) $existing->restore();
                    $existing->update($studentData);
                    $updated++;
                } else {
                    Student::create(array_merge($studentData, [
                        'external_id' => $idPerson,
                        'nis' => $idPerson, // Use idperson as NIS initially
                        'tahun_masuk' => date('Y'),
                    ]));
                    $created++;
                }

                $synced++;
            }

            $msg = "✅ Sync berhasil! {$synced} siswa diproses ({$created} baru, {$updated} diperbarui)";
            if ($classesCreated > 0) {
                $msg .= ", {$classesCreated} kelas baru dibuat otomatis";
            }

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    private function parseDate($dateStr): ?string
    {
        if (!$dateStr || $dateStr === '1970-01-01' || $dateStr === '0000-00-00') {
            return null;
        }
        try {
            return Carbon::parse($dateStr)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function cleanEmpty($value): ?string
    {
        if ($value === null || $value === '' || $value === '-') {
            return null;
        }
        return trim($value);
    }
}

