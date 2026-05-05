<?php

namespace App\Modules\Kesiswaan\Controllers;

use App\Http\Controllers\Controller;

use App\Models\StudentAttendance;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StudentAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Guru hanya lihat kelas yang dia ajar, admin lihat semua
        if ($user->hasAnyRole(['super_admin', 'waka_kurikulum', 'tata_usaha'])) {
            $classes = ClassRoom::where('is_active', true)->orderBy('nama_kelas')->get();
        } else {
            $classIds = Schedule::where('teacher_id', $user->id)->where('is_active', true)->pluck('class_id')->unique();
            $classes = ClassRoom::whereIn('id', $classIds)->orderBy('nama_kelas')->get();
        }

        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));
        $selectedClassId = $request->get('class_id');

        $students = collect();
        $attendances = collect();
        $selectedClass = null;

        if ($selectedClassId) {
            $selectedClass = ClassRoom::find($selectedClassId);
            $students = Student::where('class_id', $selectedClassId)
                ->where('status', 'aktif')
                ->orderBy('nama_lengkap')
                ->get();

            $attendances = StudentAttendance::where('class_id', $selectedClassId)
                ->whereDate('tanggal', $tanggal)
                ->get()
                ->keyBy('student_id');
        }

        return view('student-attendance.index', compact('classes', 'tanggal', 'selectedClassId', 'selectedClass', 'students', 'attendances'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'tanggal' => 'required|date',
            'schedule_id' => 'nullable|exists:schedules,id',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        foreach ($request->attendance as $data) {
            StudentAttendance::updateOrCreate(
                [
                    'student_id' => $data['student_id'],
                    'class_id' => $request->class_id,
                    'tanggal' => $request->tanggal,
                    'schedule_id' => $request->schedule_id ?? null,
                ],
                [
                    'status' => $data['status'],
                    'keterangan' => $data['keterangan'] ?? null,
                ]
            );
        }

        return redirect()->route('student-attendance.index', [
            'class_id' => $request->class_id,
            'tanggal' => $request->tanggal,
        ])->with('success', 'Absensi siswa berhasil disimpan.');
    }
}

