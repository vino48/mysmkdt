<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\ScheduleTemplate;
use App\Models\ScheduleConflict;
use App\Models\TeacherWorkload;
use App\Models\RoomAvailability;
use App\Models\ScheduleImportHistory;
use App\Services\ScheduleService;
use App\Imports\ScheduleImportEnhanced;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class ScheduleEnhancementController extends Controller
{
    protected $scheduleService;

    public function __construct(ScheduleService $scheduleService)
    {
        $this->scheduleService = $scheduleService;
    }

    // ============================================
    // SCHEDULE TEMPLATES
    // ============================================

    public function getTemplates(Request $request)
    {
        $query = ScheduleTemplate::with('academicYear');

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        return response()->json($query->get());
    }

    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'template_name' => 'required|string|max:255',
            'time_slots' => 'required|array',
            'time_slots.*.jam_ke' => 'required|integer',
            'time_slots.*.jam_mulai' => 'required|date_format:H:i',
            'time_slots.*.jam_selesai' => 'required|date_format:H:i',
            'days' => 'required|array',
            'days.*' => 'string|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'break_times' => 'nullable|array',
        ]);

        $template = ScheduleTemplate::create($validated);

        return response()->json([
            'message' => 'Template jadwal berhasil dibuat',
            'data' => $template
        ], 201);
    }

    // ============================================
    // AUTO GENERATE SCHEDULE
    // ============================================

    public function autoGenerate(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'template_id' => 'required|exists:schedule_templates,id',
            'mappings' => 'required|array',
            'mappings.*.class_id' => 'required|exists:classes,id',
            'mappings.*.subject_id' => 'required|exists:subjects,id',
            'mappings.*.teacher_id' => 'required|exists:teachers,id',
            'mappings.*.hours_per_week' => 'required|integer|min:1',
            'mappings.*.preferred_room' => 'nullable|string',
        ]);

        $result = $this->scheduleService->autoGenerateSchedule(
            $validated['academic_year_id'],
            $validated['template_id'],
            $validated['mappings']
        );

        if ($result['success']) {
            return response()->json([
                'message' => 'Jadwal berhasil di-generate',
                'data' => $result
            ]);
        }

        return response()->json([
            'message' => 'Gagal generate jadwal',
            'error' => $result['message']
        ], 422);
    }

    // ============================================
    // CONFLICT DETECTION
    // ============================================

    public function checkConflicts(Request $request, Schedule $schedule)
    {
        $conflicts = $this->scheduleService->detectConflicts($schedule);

        return response()->json([
            'has_conflicts' => !empty($conflicts),
            'conflicts' => $conflicts
        ]);
    }

    public function getAllConflicts(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'status' => 'nullable|in:detected,resolved,ignored',
        ]);

        $conflicts = $this->scheduleService->getAllConflicts(
            $validated['academic_year_id'],
            $validated['status'] ?? null
        );

        return response()->json($conflicts);
    }

    public function resolveConflict(Request $request, ScheduleConflict $conflict)
    {
        $conflict->resolve(auth()->id());

        return response()->json([
            'message' => 'Konflik berhasil diselesaikan',
            'data' => $conflict
        ]);
    }

    public function ignoreConflict(Request $request, ScheduleConflict $conflict)
    {
        $conflict->ignore(auth()->id());

        return response()->json([
            'message' => 'Konflik diabaikan',
            'data' => $conflict
        ]);
    }

    // ============================================
    // TEACHER WORKLOAD
    // ============================================

    public function getTeacherWorkloads(Request $request)
    {
        $query = TeacherWorkload::with(['teacher.user', 'academicYear']);

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->get());
    }

    public function updateWorkload(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $this->scheduleService->updateTeacherWorkloads(
            $validated['academic_year_id'],
            $validated['semester']
        );

        return response()->json([
            'message' => 'Workload guru berhasil diperbarui'
        ]);
    }

    // ============================================
    // TEACHER SCHEDULE DASHBOARD
    // ============================================

    public function getTeacherDashboard(Request $request)
    {
        $validated = $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $dashboard = $this->scheduleService->getTeacherScheduleDashboard(
            $validated['teacher_id'],
            $validated['academic_year_id']
        );

        return response()->json($dashboard);
    }

    // ============================================
    // ROOM AVAILABILITY
    // ============================================

    public function getRooms(Request $request)
    {
        $query = RoomAvailability::query();

        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }

        if ($request->filled('is_available')) {
            $query->where('is_available', $request->boolean('is_available'));
        }

        return response()->json($query->get());
    }

    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'room_name' => 'required|string|max:255',
            'room_code' => 'required|string|unique:room_availabilities,room_code',
            'room_type' => 'required|in:classroom,lab,workshop,hall,other',
            'capacity' => 'nullable|integer|min:1',
            'facilities' => 'nullable|array',
            'is_available' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        $room = RoomAvailability::create($validated);

        return response()->json([
            'message' => 'Ruangan berhasil ditambahkan',
            'data' => $room
        ], 201);
    }

    public function getAvailableRooms(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|string',
            'jam_ke' => 'required|integer',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $rooms = $this->scheduleService->getAvailableRooms(
            $validated['day'],
            $validated['jam_ke'],
            $validated['academic_year_id']
        );

        return response()->json($rooms);
    }

    // ============================================
    // SCHEDULE VALIDATION
    // ============================================

    public function validateSchedule(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'hari' => 'required|string',
            'jam_ke' => 'required|integer',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
            'ruang_kelas' => 'nullable|string',
        ]);

        // Create temporary schedule untuk validasi
        $tempSchedule = new Schedule($validated);
        $tempSchedule->id = 0; // Temporary ID

        $conflicts = $this->scheduleService->detectConflicts($tempSchedule);

        return response()->json([
            'is_valid' => empty($conflicts),
            'conflicts' => $conflicts
        ]);
    }

    // ============================================
    // IMPORT JADWAL (Format Excel/CSV)
    // ============================================

    public function importSchedule(Request $request)
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'academic_year_id' => 'required|exists:academic_years,id',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $file = $request->file('file');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('schedule-imports', $fileName, 'public');

        // Create import history
        $importHistory = ScheduleImportHistory::create([
            'academic_year_id' => $validated['academic_year_id'],
            'semester' => $validated['semester'],
            'file_name' => $fileName,
            'file_path' => $filePath,
            'status' => 'processing',
            'imported_by' => auth()->id(),
            'imported_at' => now(),
        ]);

        try {
            $import = new ScheduleImportEnhanced(
                $validated['academic_year_id'],
                $this->scheduleService
            );

            Excel::import($import, $file);

            $errors = array_merge(
                $import->getErrors(),
                $import->failures()->map(fn($failure) => 
                    "Baris {$failure->row()}: " . implode(', ', $failure->errors())
                )->toArray()
            );

            $totalRows = $import->getSuccessCount() + count($errors);

            $importHistory->update([
                'total_rows' => $totalRows,
                'success_count' => $import->getSuccessCount(),
                'failed_count' => count($errors),
                'errors' => $errors,
                'status' => count($errors) > 0 ? 'completed' : 'completed',
            ]);

            // Update teacher workload
            $this->scheduleService->updateTeacherWorkloads(
                $validated['academic_year_id'],
                $validated['semester']
            );

            return response()->json([
                'message' => 'Import jadwal selesai',
                'data' => [
                    'total_rows' => $totalRows,
                    'success_count' => $import->getSuccessCount(),
                    'failed_count' => count($errors),
                    'errors' => $errors,
                    'success_rate' => $importHistory->getSuccessRate(),
                ]
            ]);

        } catch (\Exception $e) {
            $importHistory->update([
                'status' => 'failed',
                'errors' => [$e->getMessage()],
            ]);

            return response()->json([
                'message' => 'Import gagal',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    public function getImportHistory(Request $request)
    {
        $query = ScheduleImportHistory::with(['academicYear', 'importer'])
            ->orderBy('imported_at', 'desc');

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        return response()->json($query->paginate(20));
    }

    public function downloadImportTemplate()
    {
        $headers = [
            'kelas',
            'mapel',
            'nip_guru',
            'hari',
            'jam_ke',
            'jam_mulai',
            'jam_selesai',
            'ruang'
        ];

        $exampleData = [
            ['X TKJ 1', 'Matematika', '123456789', 'Senin', 1, '07:00', '08:30', 'Ruang 3'],
            ['X TKJ 1', 'Bahasa Indonesia', '987654321', 'Senin', 2, '08:30', '10:00', 'Ruang 3'],
            ['XI RPL 1', 'Pemrograman Web', '123456789', 'Selasa', 1, '07:00', '08:30', 'Lab Komputer 1'],
        ];

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->fromArray($headers, null, 'A1');
        
        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '4472C4']],
        ];
        $sheet->getStyle('A1:H1')->applyFromArray($headerStyle);

        // Example data
        $sheet->fromArray($exampleData, null, 'A2');

        // Auto width
        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'template_import_jadwal.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    // ============================================
    // DASHBOARD JADWAL GURU (COMPACT & MUDAH)
    // ============================================

    public function getMySchedule(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        // Get teacher dari user yang login
        $user = auth()->user();
        $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();

        if (!$teacher) {
            return response()->json([
                'message' => 'Data guru tidak ditemukan'
            ], 404);
        }

        $dashboard = $this->scheduleService->getTeacherScheduleDashboard(
            $teacher->id,
            $validated['academic_year_id']
        );

        // Format untuk tampilan COMPACT
        $compactSchedule = [];
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        foreach ($days as $day) {
            $daySchedules = $dashboard['schedules'][$day] ?? collect();
            
            $compactSchedule[$day] = $daySchedules->map(function ($schedule) {
                return [
                    'jam' => $schedule->jam_mulai . ' - ' . $schedule->jam_selesai,
                    'jam_ke' => $schedule->jam_ke,
                    'mapel' => $schedule->subject->name ?? '-',
                    'kelas' => $schedule->class->name ?? '-',
                    'ruang' => $schedule->ruang_kelas ?? '-',
                ];
            })->toArray();
        }

        return response()->json([
            'teacher_name' => $user->name,
            'nip' => $user->nip,
            'total_hours_per_week' => $dashboard['total_hours'],
            'total_classes' => $dashboard['total_classes'],
            'subjects' => $dashboard['subjects'],
            'workload_status' => $dashboard['workload']->status ?? 'under',
            'workload_percentage' => $dashboard['workload']->getWorkloadPercentage() ?? 0,
            'schedule' => $compactSchedule,
        ]);
    }

    public function printMySchedule(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        $user = auth()->user();
        $teacher = \App\Models\Teacher::where('user_id', $user->id)->first();

        if (!$teacher) {
            return response()->json(['message' => 'Data guru tidak ditemukan'], 404);
        }

        $dashboard = $this->scheduleService->getTeacherScheduleDashboard(
            $teacher->id,
            $validated['academic_year_id']
        );

        // Generate PDF menggunakan view
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('schedules.teacher-schedule-pdf', [
            'teacher' => $teacher,
            'user' => $user,
            'dashboard' => $dashboard,
            'academicYear' => \App\Models\AcademicYear::find($validated['academic_year_id']),
        ]);

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('jadwal_' . str_replace(' ', '_', $user->name) . '.pdf');
    }
}
