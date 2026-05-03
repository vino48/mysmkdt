@extends('layouts.app')

@section('title', 'Zona Geofence')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">location_on</span>
                Zona Geofence (Polygon)
            </h1>
            <p class="text-sm text-gray-600 mt-1">Kelola area geofence untuk validasi absensi GPS</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Map -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">map</span>
                    Peta Zona
                </h3>
                <span class="text-xs text-gray-500">Klik pada peta untuk menambah titik polygon</span>
            </div>
            <div id="map" style="height: 500px; width: 100%;"></div>
        </div>

        <!-- Form + List -->
        <div class="space-y-4">
            <!-- Add Zone Form -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" x-data="{ showForm: false }">
                <button @click="showForm = !showForm" class="w-full px-4 py-3 flex items-center justify-between text-sm font-bold text-gray-800 hover:bg-gray-50">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined !text-base text-brand-primary">add_location</span>
                        Tambah Zona Baru
                    </span>
                    <span class="material-symbols-outlined !text-sm transition-transform" :class="showForm ? 'rotate-180' : ''">expand_more</span>
                </button>
                <div x-show="showForm" x-transition class="border-t border-gray-200">
                    <form action="{{ route('geofence.store') }}" method="POST" class="p-4 space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Zona *</label>
                            <input type="text" name="nama_zona" required placeholder="Contoh: Area Sekolah Utama" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi</label>
                            <textarea name="deskripsi" rows="2" placeholder="Deskripsi zona..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Warna</label>
                            <input type="color" name="warna" value="#033E8C" class="w-full h-8 rounded border border-gray-300">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Koordinat Polygon *</label>
                            <textarea name="polygon_coordinates" id="polygonInput" rows="3" required readonly placeholder="Klik titik-titik pada peta..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-xs font-mono bg-gray-50 focus:ring-2 focus:ring-brand-primary focus:border-transparent"></textarea>
                            <p class="text-xs text-gray-500 mt-1" id="pointCount">0 titik dipilih</p>
                        </div>
                        <div class="flex gap-2">
                            <button type="button" onclick="clearPolygon()" class="flex-1 px-3 py-2 bg-gray-100 text-gray-700 text-xs font-semibold rounded-lg hover:bg-gray-200">Reset Titik</button>
                            <button type="submit" class="flex-1 px-3 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-xs font-semibold rounded-lg hover:shadow-lg">Simpan Zona</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Zones -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-sm font-bold text-gray-800">Daftar Zona ({{ $zones->count() }})</h3>
                </div>
                <div class="divide-y divide-gray-100 max-h-[350px] overflow-y-auto">
                    @forelse($zones as $zone)
                    <div class="px-4 py-3 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 rounded-full border-2" style="background: {{ $zone->warna }}; border-color: {{ $zone->warna }};"></div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $zone->nama_zona }}</p>
                                    <p class="text-xs text-gray-500">{{ count($zone->polygon_coordinates) }} titik · {{ $zone->is_active ? '✅ Aktif' : '❌ Nonaktif' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1">
                                <form action="{{ route('geofence.toggle', $zone) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-{{ $zone->is_active ? 'yellow' : 'green' }}-600 hover:text-{{ $zone->is_active ? 'yellow' : 'green' }}-800" title="{{ $zone->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <span class="material-symbols-outlined !text-lg">{{ $zone->is_active ? 'toggle_on' : 'toggle_off' }}</span>
                                    </button>
                                </form>
                                <form action="{{ route('geofence.destroy', $zone) }}" method="POST" class="inline" onsubmit="return confirm('Hapus zona ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <span class="material-symbols-outlined !text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="px-4 py-6 text-center text-gray-500 text-sm">Belum ada zona geofence</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Initialize map centered on SMK Darut Taqwa Purwosari
    const map = L.map('map').setView([-7.7656, 112.7220], 17);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Draw existing zones
    @foreach($zones as $zone)
    (function() {
        const coords = @json($zone->polygon_coordinates);
        if (coords && coords.length >= 3) {
            L.polygon(coords, {
                color: '{{ $zone->warna }}',
                fillColor: '{{ $zone->warna }}',
                fillOpacity: 0.2,
                weight: 2,
            }).addTo(map).bindPopup('<strong>{{ $zone->nama_zona }}</strong><br>{{ $zone->is_active ? "Aktif" : "Nonaktif" }}');
        }
    })();
    @endforeach

    // Drawing new polygon
    let drawPoints = [];
    let drawMarkers = [];
    let drawPolygon = null;

    map.on('click', function(e) {
        const lat = parseFloat(e.latlng.lat.toFixed(8));
        const lng = parseFloat(e.latlng.lng.toFixed(8));
        drawPoints.push([lat, lng]);

        const marker = L.circleMarker([lat, lng], {
            radius: 6, color: '#ef4444', fillColor: '#ef4444', fillOpacity: 1
        }).addTo(map);
        drawMarkers.push(marker);

        updatePolygonPreview();
    });

    function updatePolygonPreview() {
        if (drawPolygon) map.removeLayer(drawPolygon);
        if (drawPoints.length >= 3) {
            drawPolygon = L.polygon(drawPoints, {
                color: '#ef4444', fillColor: '#ef4444', fillOpacity: 0.15, weight: 2, dashArray: '5,5'
            }).addTo(map);
        }
        document.getElementById('polygonInput').value = JSON.stringify(drawPoints);
        document.getElementById('pointCount').textContent = drawPoints.length + ' titik dipilih' + (drawPoints.length < 3 ? ' (min. 3)' : ' ✓');
    }

    function clearPolygon() {
        drawPoints = [];
        drawMarkers.forEach(m => map.removeLayer(m));
        drawMarkers = [];
        if (drawPolygon) { map.removeLayer(drawPolygon); drawPolygon = null; }
        document.getElementById('polygonInput').value = '';
        document.getElementById('pointCount').textContent = '0 titik dipilih';
    }
</script>
@endsection
