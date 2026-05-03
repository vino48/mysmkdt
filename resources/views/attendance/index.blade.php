@use('Illuminate\Support\Facades\Storage')
@extends('layouts.app')

@section('title', 'Absensi Kepegawaian')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">fingerprint</span>
                Absensi Kepegawaian
            </h1>
            <p class="text-sm text-gray-600 mt-1">Selfie + GPS Geofence Polygon</p>
        </div>
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                <button type="submit" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200 transition-colors">Lihat</button>
            </form>
            <a href="{{ route('attendance.report') }}" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-sm font-semibold hover:bg-brand-secondary transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined !text-base">assessment</span> Rekap
            </a>
            @if(auth()->user()->hasAnyRole(['super_admin']))
            <a href="{{ route('geofence.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-semibold hover:bg-purple-700 transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined !text-base">location_on</span> Geofence
            </a>
            @endif
        </div>
    </div>

    {{-- Selfie + GPS Check-in/out Panel --}}
    @if($tanggal == now()->format('Y-m-d'))
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden" x-data="attendanceSelfie()">
        <div class="px-4 py-3 border-b border-gray-200 bg-gradient-to-r from-brand-primary to-brand-secondary">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <span class="material-symbols-outlined !text-base">photo_camera</span>
                Absensi Selfie + GPS
            </h3>
        </div>
        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Camera Preview -->
                <div class="space-y-3">
                    <div class="relative bg-black rounded-lg overflow-hidden" style="aspect-ratio: 4/3;">
                        <video x-ref="video" autoplay playsinline muted class="w-full h-full object-cover" x-show="!captured"></video>
                        <canvas x-ref="canvas" class="hidden"></canvas>
                        <img x-ref="preview" x-show="captured" class="w-full h-full object-cover">
                        <div x-show="!cameraReady && !captured" class="absolute inset-0 flex items-center justify-center bg-gray-900">
                            <div class="text-center text-white">
                                <span class="material-symbols-outlined text-4xl animate-pulse">photo_camera</span>
                                <p class="text-xs mt-2">Mengaktifkan kamera...</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button @click="capturePhoto()" x-show="!captured" class="flex-1 px-3 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined !text-base">camera</span> Ambil Foto
                        </button>
                        <button @click="retakePhoto()" x-show="captured" class="flex-1 px-3 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-300 flex items-center justify-center gap-1">
                            <span class="material-symbols-outlined !text-base">refresh</span> Ulangi
                        </button>
                    </div>
                </div>

                <!-- GPS & Zone Info -->
                <div class="space-y-3">
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-xs font-bold text-gray-700 mb-2 flex items-center gap-1">
                            <span class="material-symbols-outlined !text-sm">my_location</span> Lokasi GPS
                        </p>
                        <div class="space-y-1">
                            <p class="text-xs text-gray-600">Lat: <span class="font-mono font-bold" x-text="latitude || 'Mendeteksi...'"></span></p>
                            <p class="text-xs text-gray-600">Lng: <span class="font-mono font-bold" x-text="longitude || 'Mendeteksi...'"></span></p>
                            <p class="text-xs text-gray-600">Akurasi: <span class="font-mono font-bold" x-text="accuracy ? accuracy + 'm' : '-'"></span></p>
                        </div>
                    </div>
                    <div class="p-3 rounded-lg border-2" :class="insideZone ? 'bg-green-50 border-green-300' : (latitude ? 'bg-red-50 border-red-300' : 'bg-gray-50 border-gray-200')">
                        <p class="text-xs font-bold flex items-center gap-1" :class="insideZone ? 'text-green-700' : (latitude ? 'text-red-700' : 'text-gray-700')">
                            <span class="material-symbols-outlined !text-sm" x-text="insideZone ? 'check_circle' : (latitude ? 'warning' : 'location_searching')"></span>
                            <span x-text="insideZone ? 'Dalam Zona: ' + zoneName : (latitude ? 'DILUAR ZONA SEKOLAH' : 'Mendeteksi zona...')"></span>
                        </p>
                    </div>
                    <div id="miniMap" class="rounded-lg border border-gray-200" style="height: 150px;"></div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <form method="POST" action="{{ route('attendance.checkin') }}" @submit="return submitForm($event)">
                        @csrf
                        <input type="hidden" name="latitude" x-model="latitude">
                        <input type="hidden" name="longitude" x-model="longitude">
                        <input type="hidden" name="foto_selfie" x-model="photoData">
                        <button type="submit" :disabled="!captured || !latitude" class="w-full p-4 bg-green-50 border-2 border-green-300 rounded-xl hover:bg-green-100 transition-colors text-center disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-green-600 !text-3xl mb-1">login</span>
                            <p class="font-bold text-sm text-green-700">Check-In</p>
                            <p class="text-[10px] text-green-500">Selfie + GPS Geofence</p>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('attendance.checkout') }}" @submit="return submitForm($event)">
                        @csrf
                        <input type="hidden" name="latitude" x-model="latitude">
                        <input type="hidden" name="longitude" x-model="longitude">
                        <input type="hidden" name="foto_selfie" x-model="photoData">
                        <button type="submit" :disabled="!captured || !latitude" class="w-full p-4 bg-red-50 border-2 border-red-300 rounded-xl hover:bg-red-100 transition-colors text-center disabled:opacity-50 disabled:cursor-not-allowed">
                            <span class="material-symbols-outlined text-red-600 !text-3xl mb-1">logout</span>
                            <p class="font-bold text-sm text-red-700">Check-Out</p>
                            <p class="text-[10px] text-red-500">Selfie + GPS Geofence</p>
                        </button>
                    </form>
                    <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                        <p class="text-xs text-yellow-800 flex items-center gap-1">
                            <span class="material-symbols-outlined !text-sm">info</span>
                            Pastikan foto selfie jelas dan GPS aktif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-6 gap-3">
        @php
        $statConfig = [
            'hadir' => ['icon' => 'check_circle', 'color' => 'green', 'label' => 'Hadir'],
            'terlambat' => ['icon' => 'schedule', 'color' => 'yellow', 'label' => 'Terlambat'],
            'izin' => ['icon' => 'event_busy', 'color' => 'blue', 'label' => 'Izin'],
            'sakit' => ['icon' => 'local_hospital', 'color' => 'purple', 'label' => 'Sakit'],
            'alpha' => ['icon' => 'cancel', 'color' => 'red', 'label' => 'Alpha'],
            'diluar_zona' => ['icon' => 'wrong_location', 'color' => 'orange', 'label' => 'Luar Zona'],
        ];
        @endphp
        @foreach($statConfig as $key => $cfg)
        <div class="bg-white border border-gray-200 rounded-lg p-3 text-center">
            <span class="material-symbols-outlined text-{{ $cfg['color'] }}-500 !text-xl">{{ $cfg['icon'] }}</span>
            <p class="text-lg font-bold text-gray-800 mt-1">{{ $stats[$key] ?? 0 }}</p>
            <p class="text-[10px] text-gray-500 uppercase font-semibold">{{ $cfg['label'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">Pegawai</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">Masuk</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">Keluar</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">Zona</th>
                        <th class="text-center px-4 py-3 font-bold text-gray-700 uppercase tracking-wider">Selfie</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($attendances as $att)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-brand-primary/10 text-brand-primary rounded-full flex items-center justify-center font-bold text-xs">{{ substr($att->user->nama_lengkap, 0, 1) }}</div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $att->user->nama_lengkap }}</p>
                                    <p class="text-gray-500">{{ $att->user->jabatan ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-center font-mono text-gray-700 font-semibold">{{ $att->jam_masuk ? substr($att->jam_masuk, 0, 5) : '-' }}</td>
                        <td class="px-4 py-3 text-center font-mono text-gray-700 font-semibold">{{ $att->jam_keluar ? substr($att->jam_keluar, 0, 5) : '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            @php $sc = ['hadir'=>'bg-green-100 text-green-800','terlambat'=>'bg-yellow-100 text-yellow-800','izin'=>'bg-blue-100 text-blue-800','sakit'=>'bg-purple-100 text-purple-800','alpha'=>'bg-red-100 text-red-800']; @endphp
                            <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold {{ $sc[$att->status] ?? 'bg-gray-100 text-gray-600' }}">{{ strtoupper($att->status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($att->is_inside_zone_masuk)
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 bg-green-100 text-green-800 rounded-full text-[10px] font-bold">
                                    <span class="material-symbols-outlined !text-xs">check</span> Dalam
                                </span>
                            @elseif($att->latitude_masuk)
                                <span class="inline-flex items-center gap-0.5 px-2 py-0.5 bg-red-100 text-red-800 rounded-full text-[10px] font-bold">
                                    <span class="material-symbols-outlined !text-xs">close</span> Luar
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($att->foto_masuk)
                                <a href="{{ Storage::url($att->foto_masuk) }}" target="_blank" class="text-brand-primary hover:text-brand-secondary">
                                    <span class="material-symbols-outlined !text-lg">photo_camera</span>
                                </a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada data absensi untuk tanggal ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
function attendanceSelfie() {
    return {
        cameraReady: false, captured: false, photoData: '',
        latitude: null, longitude: null, accuracy: null,
        insideZone: false, zoneName: '',
        stream: null, miniMap: null, marker: null,

        init() { this.startCamera(); this.getLocation(); },

        async startCamera() {
            try {
                this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: 640, height: 480 } });
                this.$refs.video.srcObject = this.stream;
                this.cameraReady = true;
            } catch (e) { console.error('Camera error:', e); }
        },

        capturePhoto() {
            const v = this.$refs.video, c = this.$refs.canvas;
            c.width = v.videoWidth; c.height = v.videoHeight;
            c.getContext('2d').drawImage(v, 0, 0);
            this.photoData = c.toDataURL('image/jpeg', 0.8);
            this.$refs.preview.src = this.photoData;
            this.captured = true;
        },

        retakePhoto() { this.captured = false; this.photoData = ''; },

        getLocation() {
            if (!navigator.geolocation) return;
            navigator.geolocation.watchPosition(
                (p) => { this.latitude = p.coords.latitude.toFixed(8); this.longitude = p.coords.longitude.toFixed(8); this.accuracy = Math.round(p.coords.accuracy); this.updateMiniMap(); this.checkGeofence(); },
                (e) => console.error('GPS:', e), { enableHighAccuracy: true, maximumAge: 5000 }
            );
        },

        updateMiniMap() {
            if (!this.latitude) return;
            const lat = parseFloat(this.latitude), lng = parseFloat(this.longitude);
            if (!this.miniMap) {
                this.miniMap = L.map('miniMap', { zoomControl: false }).setView([lat, lng], 17);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(this.miniMap);
                this.marker = L.circleMarker([lat, lng], { radius: 8, color: '#033E8C', fillColor: '#033E8C', fillOpacity: 1 }).addTo(this.miniMap);
                @foreach($zones as $zone)
                L.polygon(@json($zone->polygon_coordinates), { color: '{{ $zone->warna }}', fillColor: '{{ $zone->warna }}', fillOpacity: 0.15, weight: 2 }).addTo(this.miniMap);
                @endforeach
            } else { this.marker.setLatLng([lat, lng]); this.miniMap.setView([lat, lng]); }
        },

        async checkGeofence() {
            if (!this.latitude) return;
            try {
                const r = await fetch('{{ route("geofence.check-point") }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: JSON.stringify({ latitude: this.latitude, longitude: this.longitude }) });
                const d = await r.json(); this.insideZone = d.inside; this.zoneName = d.zone?.nama || '';
            } catch (e) {}
        },

        submitForm(e) {
            if (!this.captured) { alert('Ambil foto selfie dulu!'); return false; }
            if (!this.latitude) { alert('GPS belum aktif!'); return false; }
            return true;
        }
    }
}
</script>
@endsection
