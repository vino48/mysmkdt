<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class StudentSyncController extends Controller
{
    /**
     * Sync students from Yayasan API
     * API returns array of student objects with idperson as primary key
     */
    public function sync(Request $request)
    {
        $request->validate([
            'api_url' => 'required|url',
        ]);

        try {
            $response = Http::timeout(30)->get($request->api_url);

            if (!$response->successful()) {
                return back()->with('error', 'Gagal mengambil data dari API Yayasan. Status: ' . $response->status());
            }

            $data = $response->json();
            if (!is_array($data)) {
                return back()->with('error', 'Format response API tidak valid.');
            }

            // Filter only SMK students
            $smkStudents = collect($data)->filter(fn($s) => ($s['UnitFormal'] ?? '') === 'SMK');

            $synced = 0;
            $created = 0;
            $updated = 0;

            foreach ($smkStudents as $apiStudent) {
                $idPerson = $apiStudent['idperson'] ?? null;
                if (!$idPerson) continue;

                // Find class by name
                $className = $apiStudent['KelasFormal'] ?? null;
                $classId = null;
                if ($className) {
                    $class = ClassRoom::where('nama_kelas', $className)->first();
                    $classId = $class?->id;
                }

                // Determine santri status
                $isSantri = !empty($apiStudent['AsramaPondok']) && $apiStudent['AsramaPondok'] !== '-';

                // Map API data to our schema
                $studentData = [
                    'nama_lengkap' => $apiStudent['nama'] ?? 'Unknown',
                    'jenis_kelamin' => ($apiStudent['gender'] ?? 'L') === 'L' ? 'L' : 'P',
                    'tempat_lahir' => $apiStudent['lahirtempat'] ?? null,
                    'tanggal_lahir' => $this->parseDate($apiStudent['lahirtanggal'] ?? null),
                    'no_hp_ortu' => $apiStudent['phone'] ?? null,
                    'class_id' => $classId,
                    'id_kelas_formal' => $apiStudent['idkelasFormal'] ?? null,
                    // Pesantren
                    'is_santri' => $isSantri,
                    'nama_asrama' => $isSantri ? ($apiStudent['AsramaPondok'] ?? null) : null,
                    'nomor_kamar' => $apiStudent['KamarPondok'] ?? null,
                    'id_kelas_pondok' => $apiStudent['idkelasPondok'] ?? null,
                    // Diniyah
                    'tingkat_diniyah' => $apiStudent['TingkatDiniyah'] ?? null,
                    'id_kelas_diniyah' => $apiStudent['idkelasDiniyah'] ?? null,
                    'kelas_diniyah' => $apiStudent['KelasDiniyah'] ?? null,
                    // Status
                    'status' => ($apiStudent['siswa_status'] ?? '1') == '1' ? 'aktif' : 'non-aktif',
                    'last_synced_at' => now(),
                    'sync_status' => 'synced',
                ];

                // Upsert by external_id (idperson)
                $existing = Student::where('external_id', $idPerson)->first();

                if ($existing) {
                    $existing->update($studentData);
                    $updated++;
                } else {
                    // Generate NIS for new students
                    $lastNis = Student::orderByDesc('nis')->value('nis');
                    $newNis = str_pad((int)$lastNis + 1, 6, '0', STR_PAD_LEFT);

                    Student::create(array_merge($studentData, [
                        'external_id' => $idPerson,
                        'nis' => $newNis,
                        'tahun_masuk' => date('Y'),
                    ]));
                    $created++;
                }

                $synced++;
            }

            return back()->with('success', "Sync berhasil! Total: {$synced} siswa SMK ({$created} baru, {$updated} diperbarui).");

        } catch (\Exception $e) {
            return back()->with('error', 'Error saat sync: ' . $e->getMessage());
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
}
