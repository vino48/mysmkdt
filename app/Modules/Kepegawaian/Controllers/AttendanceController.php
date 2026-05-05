<?php

namespace App\Modules\Kepegawaian\Controllers;

use App\Http\Controllers\Controller;

use App\Models\AttendanceStructural;
use App\Models\GeofenceZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));

        $attendances = AttendanceStructural::with(['user', 'geofenceZoneMasuk'])
            ->whereDate('tanggal', $tanggal)
            ->orderBy('jam_masuk')
            ->get();

        $stats = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'terlambat' => $attendances->where('status', 'terlambat')->count(),
            'izin' => $attendances->where('status', 'izin')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
            'diluar_zona' => $attendances->where('is_inside_zone_masuk', false)->whereNotNull('latitude_masuk')->count(),
        ];

        $zones = GeofenceZone::where('is_active', true)->get();

        return view('attendance.index', compact('attendances', 'tanggal', 'stats', 'zones'));
    }

    public function checkin(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'foto_selfie' => 'required|string', // base64 image from camera
        ]);

        $user = auth()->user();
        $today = Carbon::today()->format('Y-m-d');

        $existing = AttendanceStructural::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah melakukan check-in hari ini.');
        }

        // Save selfie photo from base64
        $fotoPath = null;
        if ($request->foto_selfie) {
            $imageData = $request->foto_selfie;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $ext = strtolower($type[1]);
                $imageData = base64_decode($imageData);
                $filename = 'selfie-masuk/' . $user->id . '-' . $today . '-' . time() . '.' . $ext;
                Storage::disk('public')->put($filename, $imageData);
                $fotoPath = $filename;
            }
        }

        // Check geofence polygon
        $lat = $request->latitude;
        $lng = $request->longitude;
        $insideZone = false;
        $zoneId = null;

        $zones = GeofenceZone::where('is_active', true)->get();
        foreach ($zones as $zone) {
            if ($zone->containsPoint($lat, $lng)) {
                $insideZone = true;
                $zoneId = $zone->id;
                break;
            }
        }

        $now = Carbon::now();
        $batasJam = Carbon::createFromTime(7, 15);

        AttendanceStructural::create([
            'user_id' => $user->id,
            'tanggal' => $today,
            'jam_masuk' => $now->format('H:i:s'),
            'status' => $now->gt($batasJam) ? 'terlambat' : 'hadir',
            'latitude_masuk' => $lat,
            'longitude_masuk' => $lng,
            'foto_masuk' => $fotoPath,
            'geofence_zone_id_masuk' => $zoneId,
            'is_inside_zone_masuk' => $insideZone,
            'device_info' => $request->header('User-Agent'),
        ]);

        $msg = 'Check-in berhasil pada ' . $now->format('H:i');
        if (!$insideZone) {
            $msg .= ' ⚠️ DILUAR ZONA SEKOLAH';
        }

        return back()->with($insideZone ? 'success' : 'warning', $msg);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'foto_selfie' => 'required|string',
        ]);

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

        // Save selfie photo
        $fotoPath = null;
        if ($request->foto_selfie) {
            $imageData = $request->foto_selfie;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
                $ext = strtolower($type[1]);
                $imageData = base64_decode($imageData);
                $filename = 'selfie-keluar/' . $user->id . '-' . $today . '-' . time() . '.' . $ext;
                Storage::disk('public')->put($filename, $imageData);
                $fotoPath = $filename;
            }
        }

        // Check geofence
        $lat = $request->latitude;
        $lng = $request->longitude;
        $insideZone = false;
        $zoneId = null;

        $zones = GeofenceZone::where('is_active', true)->get();
        foreach ($zones as $zone) {
            if ($zone->containsPoint($lat, $lng)) {
                $insideZone = true;
                $zoneId = $zone->id;
                break;
            }
        }

        $attendance->update([
            'jam_keluar' => Carbon::now()->format('H:i:s'),
            'latitude_keluar' => $lat,
            'longitude_keluar' => $lng,
            'foto_keluar' => $fotoPath,
            'geofence_zone_id_keluar' => $zoneId,
            'is_inside_zone_keluar' => $insideZone,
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

