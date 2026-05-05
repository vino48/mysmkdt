<?php

namespace App\Imports;

use App\Models\Schedule;
use App\Models\ClassRoom;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Services\ScheduleService;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Support\Facades\DB;

class ScheduleImportEnhanced implements 
    ToModel, 
    WithHeadingRow, 
    WithValidation,
    SkipsOnError,
    SkipsOnFailure
{
    use SkipsErrors, SkipsFailures;

    protected $academicYearId;
    protected $scheduleService;
    protected $errors = [];
    protected $successCount = 0;

    public function __construct(int $academicYearId, ScheduleService $scheduleService)
    {
        $this->academicYearId = $academicYearId;
        $this->scheduleService = $scheduleService;
    }

    /**
     * Format Excel/CSV yang diharapkan:
     * 
     * | kelas | mapel | nip_guru | hari | jam_ke | jam_mulai | jam_selesai | ruang |
     * |-------|-------|----------|------|--------|-----------|-------------|-------|
     * | X TKJ 1 | Matematika | 123456 | Senin | 1 | 07:00 | 08:30 | Ruang 3 |
     */
    public function model(array $row)
    {
        try {
            // Cari kelas
            $class = ClassRoom::where('name', trim($row['kelas']))->first();
            if (!$class) {
                $this->errors[] = "Kelas '{$row['kelas']}' tidak ditemukan";
                return null;
            }

            // Cari mapel
            $subject = Subject::where('name', trim($row['mapel']))->first();
            if (!$subject) {
                $this->errors[] = "Mapel '{$row['mapel']}' tidak ditemukan";
                return null;
            }

            // Cari guru berdasarkan NIP
            $teacher = Teacher::whereHas('user', function ($q) use ($row) {
                $q->where('nip', trim($row['nip_guru']));
            })->first();

            if (!$teacher) {
                $this->errors[] = "Guru dengan NIP '{$row['nip_guru']}' tidak ditemukan";
                return null;
            }

            // Validasi hari
            $validDays = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            $day = ucfirst(strtolower(trim($row['hari'])));
            if (!in_array($day, $validDays)) {
                $this->errors[] = "Hari '{$row['hari']}' tidak valid";
                return null;
            }

            // Create schedule
            $schedule = new Schedule([
                'academic_year_id' => $this->academicYearId,
                'class_id' => $class->id,
                'subject_id' => $subject->id,
                'teacher_id' => $teacher->id,
                'hari' => $day,
                'jam_ke' => (int) $row['jam_ke'],
                'jam_mulai' => $row['jam_mulai'],
                'jam_selesai' => $row['jam_selesai'],
                'ruang_kelas' => $row['ruang'] ?? null,
                'is_active' => true,
            ]);

            // Validasi conflict sebelum save
            $conflicts = $this->scheduleService->detectConflicts($schedule);
            
            if (!empty($conflicts)) {
                $conflictMessages = array_map(fn($c) => $c['message'], $conflicts);
                $this->errors[] = "Baris {$row['kelas']} - {$row['hari']} jam {$row['jam_ke']}: " . implode(', ', $conflictMessages);
                return null;
            }

            $this->successCount++;
            return $schedule;

        } catch (\Exception $e) {
            $this->errors[] = "Error pada baris: " . $e->getMessage();
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'kelas' => 'required|string',
            'mapel' => 'required|string',
            'nip_guru' => 'required',
            'hari' => 'required|string',
            'jam_ke' => 'required|integer|min:1',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
            'ruang' => 'nullable|string',
        ];
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }
}
