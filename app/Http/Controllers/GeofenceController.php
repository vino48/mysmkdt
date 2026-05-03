<?php

namespace App\Http\Controllers;

use App\Models\GeofenceZone;
use Illuminate\Http\Request;

class GeofenceController extends Controller
{
    public function index()
    {
        $zones = GeofenceZone::orderBy('nama_zona')->get();
        return view('geofence.index', compact('zones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_zona' => 'required|max:100',
            'polygon_coordinates' => 'required|json',
            'deskripsi' => 'nullable',
            'warna' => 'nullable|max:10',
        ]);

        $coordinates = json_decode($request->polygon_coordinates, true);

        if (!$coordinates || count($coordinates) < 3) {
            return back()->with('error', 'Polygon harus memiliki minimal 3 titik koordinat.');
        }

        GeofenceZone::create([
            'nama_zona' => $request->nama_zona,
            'deskripsi' => $request->deskripsi,
            'polygon_coordinates' => $coordinates,
            'warna' => $request->warna ?? '#033E8C',
        ]);

        return back()->with('success', 'Zona geofence berhasil ditambahkan.');
    }

    public function update(Request $request, GeofenceZone $zone)
    {
        $request->validate([
            'nama_zona' => 'required|max:100',
            'polygon_coordinates' => 'required|json',
        ]);

        $coordinates = json_decode($request->polygon_coordinates, true);

        $zone->update([
            'nama_zona' => $request->nama_zona,
            'deskripsi' => $request->deskripsi,
            'polygon_coordinates' => $coordinates,
            'warna' => $request->warna ?? $zone->warna,
        ]);

        return back()->with('success', 'Zona geofence berhasil diperbarui.');
    }

    public function destroy(GeofenceZone $zone)
    {
        $zone->delete();
        return back()->with('success', 'Zona geofence berhasil dihapus.');
    }

    public function toggleActive(GeofenceZone $zone)
    {
        $zone->update(['is_active' => !$zone->is_active]);
        return back()->with('success', 'Status zona berhasil diubah.');
    }

    // API endpoint for checking if point is inside any active zone
    public function checkPoint(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $lat = $request->latitude;
        $lng = $request->longitude;

        $zones = GeofenceZone::where('is_active', true)->get();
        $insideZone = null;

        foreach ($zones as $zone) {
            if ($zone->containsPoint($lat, $lng)) {
                $insideZone = $zone;
                break;
            }
        }

        return response()->json([
            'inside' => $insideZone !== null,
            'zone' => $insideZone ? [
                'id' => $insideZone->id,
                'nama' => $insideZone->nama_zona,
            ] : null,
        ]);
    }
}
