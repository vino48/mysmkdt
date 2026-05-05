<?php

namespace App\Modules\Akademik\Controllers;

use App\Http\Controllers\Controller;

use App\Models\AttendanceTeaching;
use App\Models\Schedule;
use App\Models\AcademicYear;
use App\Models\TeachingJournal;
use App\Models\StudentAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceTeachingController extends Controller
{
    /**
     * Halaman utama: daftar jadwal hari ini + status absensi mengajar
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));
        $academicYear = AcademicYear::where('is_active', true)->first();

        // Tentukan hari
        $hariMap = ['Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Ahad'];
        $hari = $hariMap[Carbon::parse($tanggal)->format('l')] ?? 'Senin';

        // Ambil jadwal hari ini
        $query = Schedule::with(['subject', 'classRoom', 'teacher'])
            ->where('academic_year_id', $academicYear?->id)
            ->where('hari', $hari)
            ->where('is_active', true)
            ->orderBy('jam_ke');

        // Guru hanya lihat jadwalnya, admin/waka lihat semua
        if (!$user->hasAnyRole(['super_admin', 'waka_kurikulum', 'kepala_sekolah'])) {
            $query->where('teacher_id', $user->id);
        }

        $schedules = $query->get();

        // Ambil data absensi mengajar yang sudah diisi
        $attendances = AttendanceTeaching::whereDate('tanggal', $tanggal)
            ->whereIn('schedule_id', $schedules->pluck('id'))
            ->get()
            ->keyBy('schedule_id');

        // Cek jurnal yang sudah diisi
        $journals = TeachingJournal::whereDate('tanggal', $tanggal)
            ->whereIn('schedule_id', $schedules->pluck('id'))
            ->get()
            ->keyBy('schedule_id');

        // Cek absensi siswa yang sudah diisi
        $studentAttendances = StudentAttendance::whereDate('tanggal', $tanggal)
            ->whereIn('schedule_id', $schedules->pluck('id'))
            ->get()
            ->groupBy('schedule_id');

        return view('attendance-teaching.index', compact(
            'schedules', 'attendances', 'journals', 'studentAttendances',
            'tanggal', 'hari', 'academicYear'
        ));
    }

    /**
     * Guru konfirmasi hadir mengajar
     */
    public function checkin(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'tanggal' => 'required|date',
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);

        $existing = AttendanceTeaching::where('schedule_id', $request->schedule_id)
            ->whereDate('tanggal', $request->tanggal)
            ->first();

        if ($existing) {
            return back()->with('error', 'Sudah tercatat hadir untuk jadwal ini.');
        }

        AttendanceTeaching::create([
            'schedule_id' => $request->schedule_id,
            'teacher_id' => $schedule->teacher_id,
            'tanggal' => $request->tanggal,
            'jam_mulai_actual' => Carbon::now()->format('H:i:s'),
            'status' => 'hadir',
            'jumlah_siswa_hadir' => 0,
        ]);

        return back()->with('success', 'Berhasil check-in mengajar: ' . $schedule->subject->nama_mapel . ' - ' . $schedule->classRoom->nama_kelas);
    }

    /**
     * Update status (izin/sakit/kosong) oleh piket/waka
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,izin,sakit,kosong',
            'keterangan' => 'nullable|string',
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);

        AttendanceTeaching::updateOrCreate(
            [
                'schedule_id' => $request->schedule_id,
                'tanggal' => $request->tanggal,
            ],
            [
                'teacher_id' => $schedule->teacher_id,
                'status' => $request->status,
                'keterangan' => $request->keterangan,
            ]
        );

        return back()->with('success', 'Status absensi mengajar diperbarui.');
    }
}




