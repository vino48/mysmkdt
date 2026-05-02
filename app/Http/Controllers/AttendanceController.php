<?php

namespace App\Http\Controllers;

use App\Models\AttendanceStructural;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));

        $attendances = AttendanceStructural::with('user')
            ->whereDate('tanggal', $tanggal)
            ->orderBy('jam_masuk')
            ->get();

        // Statistik
        $stats = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'terlambat' => $attendances->where('status', 'terlambat')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
        ];

        return view('attendance.index', compact('attendances', 'tanggal', 'stats'));
    }

    public function checkin(Request $request)
    {
        $request->validate([
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $user = auth()->user();
        $today = Carbon::today()->format('Y-m-d');

        $existing = AttendanceStructural::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan check-in hari ini.');
        }

        $now = Carbon::now();
        $batasJam = Carbon::createFromTime(7, 15); // 07:15 batas terlambat

        AttendanceStructural::create([
            'user_id' => $user->id,
            'tanggal' => $today,
            'jam_masuk' => $now->format('H:i:s'),
            'status' => $now->gt($batasJam) ? 'terlambat' : 'hadir',
            'latitude_masuk' => $request->get('latitude'),
            'longitude_masuk' => $request->get('longitude'),
        ]);

        return back()->with('success', 'Check-in berhasil pada ' . $now->format('H:i'));
    }

    public function checkout(Request $request)
    {
        $user = auth()->user();
        $today = Carbon::today()->format('Y-m-d');

        $attendance = AttendanceStructural::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Anda belum melakukan check-in hari ini.');
        }

        if ($attendance->jam_keluar) {
            return back()->with('error', 'Anda sudah melakukan check-out hari ini.');
        }

        $attendance->update([
            'jam_keluar' => Carbon::now()->format('H:i:s'),
            'latitude_keluar' => $request->get('latitude'),
            'longitude_keluar' => $request->get('longitude'),
        ]);

        return back()->with('success', 'Check-out berhasil pada ' . Carbon::now()->format('H:i'));
    }

    public function report(Request $request)
    {
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $startDate = Carbon::parse($bulan . '-01');
        $endDate = $startDate->copy()->endOfMonth();

        $attendances = AttendanceStructural::with('user')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('user_id')
            ->orderBy('tanggal')
            ->get()
            ->groupBy('user_id');

        return view('attendance.report', compact('attendances', 'bulan', 'startDate', 'endDate'));
    }
}
