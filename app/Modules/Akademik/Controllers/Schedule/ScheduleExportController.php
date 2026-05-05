<?php

namespace App\Modules\Akademik\Controllers\Schedule;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassRoom;
use App\Models\Schedule;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ScheduleExportController extends Controller
{
    /**
     * Halaman export jadwal
     */
    public function index(Request $request)
    {
        $academicYears = AcademicYear::orderBy('tanggal_mulai', 'desc')->get();
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);

        return view('akademik.schedule-export.index', compact('academicYears', 'academicYearId'));
    }

    /**
     * Export jadwal ke Excel (format matrix seperti yang biasa dipakai)
     * Format: HARI | JAM | DURASI | KELAS-1 | KELAS-2 | ... (isi = kode guru)
     */
    public function exportExcel(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);
        $tingkat = $request->get('tingkat'); // null = semua, 10/11/12

        $data = $this->buildScheduleMatrix($academicYearId, $tingkat);

        return Excel::download(
            new \App\Exports\ScheduleMatrixExport($data),
            'Jadwal_' . ($tingkat ? "Kelas_{$tingkat}_" : 'Semua_') . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Export jadwal PDF per kelas
     */
    public function exportPdfPerKelas(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);
        $classId = $request->get('class_id');

        $classRoom = ClassRoom::findOrFail($classId);
        $schedules = $this->getSchedulesForClass($academicYearId, $classId);
        $timeSlots = $this->getTimeSlots($academicYearId);

        return view('akademik.schedule-export.pdf-kelas', compact('classRoom', 'schedules', 'timeSlots'));
    }

    /**
     * Export jadwal PDF per guru
     */
    public function exportPdfPerGuru(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);
        $teacherId = $request->get('teacher_id');

        $teacher = User::findOrFail($teacherId);
        $schedules = $this->getSchedulesForTeacher($academicYearId, $teacherId);
        $timeSlots = $this->getTimeSlots($academicYearId);

        return view('akademik.schedule-export.pdf-guru', compact('teacher', 'schedules', 'timeSlots'));
    }

    /**
     * Export jadwal PDF besar (semua kelas, untuk ditempel)
     */
    public function exportPdfFull(Request $request)
    {
        $academicYearId = $request->get('academic_year_id', AcademicYear::where('is_active', true)->first()?->id);
        $tingkat = $request->get('tingkat');

        $data = $this->buildScheduleMatrix($academicYearId, $tingkat);

        return view('akademik.schedule-export.pdf-full', compact('data', 'tingkat'));
    }

    // ─── Private Helpers ─────────────────────────────────────────

    /**
     * Build schedule matrix (format Excel)
     */
    private function buildScheduleMatrix(int $academicYearId, ?int $tingkat = null): array
    {
        // Get all classes
        $classes = ClassRoom::where('is_active', true)
            ->when($tingkat, fn($q) => $q->where('tingkat', $tingkat))
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        // Get time slots
        $timeSlots = TimeSlot::where('academic_year_id', $academicYearId)
            ->where('is_active', true)
            ->where('is_break', false)
            ->orderBy('day_of_week')
            ->orderBy('slot_number')
            ->get();

        // Get all schedules
        $schedules = Schedule::where('academic_year_id', $academicYearId)
            ->whereIn('status', ['draft', 'published'])
            ->with(['teacher', 'subject', 'classRoom', 'timeSlot'])
            ->get();

        // Build matrix
        // Hari dimulai dari Sabtu (day_of_week: 1=Sabtu, 2=Minggu, ..., 6=Kamis)
        $days = [1 => 'SABTU', 2 => 'MINGGU', 3 => 'SENIN', 4 => 'SELASA', 5 => 'RABU', 6 => 'KAMIS'];

        $matrix = [];
        foreach ($days as $dayNum => $dayName) {
            $daySlots = $timeSlots->where('day_of_week', $dayNum)->sortBy('slot_number');

            foreach ($daySlots as $slot) {
                $row = [
                    'hari' => $dayName,
                    'jam_ke' => $slot->slot_number,
                    'durasi' => $slot->start_time . ' - ' . $slot->end_time,
                    'is_special' => $this->isSpecialSlot($dayNum, $slot->slot_number),
                    'special_label' => $this->getSpecialSlotLabel($dayNum, $slot->slot_number),
                    'kelas' => [],
                ];

                foreach ($classes as $class) {
                    $schedule = $schedules->first(function ($s) use ($class, $slot) {
                        return $s->class_id == $class->id && $s->time_slot_id == $slot->id;
                    });

                    $row['kelas'][$class->id] = [
                        'nama_kelas' => $class->nama_kelas,
                        'kode_guru' => $schedule?->teacher?->kode_guru ?? '',
                        'nama_guru' => $schedule?->teacher?->nama_lengkap ?? '',
                        'mapel' => $schedule?->subject?->nama_mapel ?? '',
                        'kode_mapel' => $schedule?->subject?->kode_mapel ?? '',
                    ];
                }

                $matrix[] = $row;
            }
        }

        return [
            'matrix' => $matrix,
            'classes' => $classes,
            'days' => $days,
            'academic_year_id' => $academicYearId,
        ];
    }

    /**
     * Get schedules for a specific class
     */
    private function getSchedulesForClass(int $academicYearId, int $classId): array
    {
        $schedules = Schedule::where('academic_year_id', $academicYearId)
            ->where('class_id', $classId)
            ->whereIn('status', ['draft', 'published'])
            ->with(['teacher', 'subject', 'timeSlot'])
            ->get();

        $days = [1 => 'SABTU', 2 => 'MINGGU', 3 => 'SENIN', 4 => 'SELASA', 5 => 'RABU', 6 => 'KAMIS'];
        $result = [];

        foreach ($days as $dayNum => $dayName) {
            $daySchedules = $schedules->filter(fn($s) => $s->timeSlot && $s->timeSlot->day_of_week == $dayNum)
                ->sortBy(fn($s) => $s->timeSlot->slot_number);

            $result[$dayName] = $daySchedules;
        }

        return $result;
    }

    /**
     * Get schedules for a specific teacher
     */
    private function getSchedulesForTeacher(int $academicYearId, int $teacherId): array
    {
        $schedules = Schedule::where('academic_year_id', $academicYearId)
            ->where('teacher_id', $teacherId)
            ->whereIn('status', ['draft', 'published'])
            ->with(['classRoom', 'subject', 'timeSlot'])
            ->get();

        $days = [1 => 'SABTU', 2 => 'MINGGU', 3 => 'SENIN', 4 => 'SELASA', 5 => 'RABU', 6 => 'KAMIS'];
        $result = [];

        foreach ($days as $dayNum => $dayName) {
            $daySchedules = $schedules->filter(fn($s) => $s->timeSlot && $s->timeSlot->day_of_week == $dayNum)
                ->sortBy(fn($s) => $s->timeSlot->slot_number);

            $result[$dayName] = $daySchedules;
        }

        return $result;
    }

    /**
     * Get time slots for academic year
     */
    private function getTimeSlots(int $academicYearId): Collection
    {
        return TimeSlot::where('academic_year_id', $academicYearId)
            ->where('is_active', true)
            ->where('is_break', false)
            ->orderBy('slot_number')
            ->get();
    }

    /**
     * Check if slot is special (non-KBM)
     */
    private function isSpecialSlot(int $dayOfWeek, int $slotNumber): bool
    {
        // Sabtu JP-1 = RELIGI/DISIPLIN
        if ($dayOfWeek == 1 && $slotNumber == 1) return true;
        // Selasa JP-7 & JP-8 = KEAGAMAAN
        if ($dayOfWeek == 4 && in_array($slotNumber, [7, 8])) return true;

        return false;
    }

    /**
     * Get special slot label
     */
    private function getSpecialSlotLabel(int $dayOfWeek, int $slotNumber): string
    {
        if ($dayOfWeek == 1 && $slotNumber == 1) return 'RELIGI/DISIPLIN';
        if ($dayOfWeek == 4 && in_array($slotNumber, [7, 8])) return 'KEAGAMAAN';

        return '';
    }
}
