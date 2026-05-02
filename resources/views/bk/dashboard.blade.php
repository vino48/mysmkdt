@extends('layouts.app')

@section('title', 'Dashboard BK')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-brand-primary">psychology</span>
            Dashboard Bimbingan Konseling
        </h1>
        <p class="text-sm text-gray-600 mt-1">Ringkasan layanan BK bulan ini</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600 !text-xl">chat</span>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Sesi Bulan Ini</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['sesi_bulan_ini'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-600 !text-xl">schedule</span>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Janji Pending</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['appointment_pending'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600 !text-xl">forward_to_inbox</span>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Rujukan Aktif</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['rujukan_aktif'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600 !text-xl">assignment</span>
                </div>
                <div>
                    <p class="text-xs text-gray-500">RPL Aktif</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['rpl_aktif'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-red-600 !text-xl">warning</span>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Kasus Open</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['kasus_open'] }}</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-orange-600 !text-xl">visibility</span>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Siswa Monitor</p>
                    <p class="text-xl font-bold text-gray-800">{{ $stats['siswa_monitoring'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <a href="{{ route('bk.sessions.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow flex items-center gap-3">
            <div class="w-10 h-10 bg-brand-primary/10 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-brand-primary">add_circle</span>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">Catat Sesi Baru</p>
                <p class="text-xs text-gray-500">Konseling individual/kelompok</p>
            </div>
        </a>
        <a href="{{ route('bk.appointments.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow flex items-center gap-3">
            <div class="w-10 h-10 bg-brand-secondary/10 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-brand-secondary">calendar_month</span>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">Buat Janji Temu</p>
                <p class="text-xs text-gray-500">Jadwalkan konseling</p>
            </div>
        </a>
        <a href="{{ route('bk.referrals.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-purple-600">forward_to_inbox</span>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">Buat Rujukan</p>
                <p class="text-xs text-gray-500">Rujuk ke profesional</p>
            </div>
        </a>
        <a href="{{ route('bk.documents.create') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow flex items-center gap-3">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <span class="material-symbols-outlined text-green-600">upload</span>
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">Upload Dokumen</p>
                <p class="text-xs text-gray-500">Arsip digital BK</p>
            </div>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Sessions -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-brand-primary">chat</span>
                    Sesi Konseling Terakhir
                </h3>
                <a href="{{ route('bk.sessions.index') }}" class="text-xs text-brand-primary hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($recentSessions as $session)
                <div class="px-4 py-3 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $session->student->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ ucfirst($session->jenis) }} · {{ ucfirst($session->bidang) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-600">{{ $session->tanggal->format('d M Y') }}</p>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                                @if($session->status == 'selesai') bg-green-100 text-green-800
                                @elseif($session->status == 'lanjut') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">{{ ucfirst($session->status) }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-4 py-6 text-center text-gray-500 text-sm">Belum ada sesi konseling</div>
                @endforelse
            </div>
        </div>

        <!-- Pending Appointments -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <span class="material-symbols-outlined !text-base text-yellow-600">schedule</span>
                    Janji Temu Menunggu Persetujuan
                </h3>
                <a href="{{ route('bk.appointments.index') }}" class="text-xs text-brand-primary hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($pendingAppointments as $apt)
                <div class="px-4 py-3 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $apt->student->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ $apt->keperluan }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-600">{{ $apt->tanggal->format('d M Y') }} · {{ $apt->jam }}</p>
                            <div class="flex gap-1 mt-1">
                                <form action="{{ route('bk.appointments.update-status', $apt) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button class="px-2 py-0.5 bg-green-100 text-green-700 text-[10px] font-semibold rounded hover:bg-green-200">Setujui</button>
                                </form>
                                <form action="{{ route('bk.appointments.update-status', $apt) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="declined">
                                    <button class="px-2 py-0.5 bg-red-100 text-red-700 text-[10px] font-semibold rounded hover:bg-red-200">Tolak</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-4 py-6 text-center text-gray-500 text-sm">Tidak ada janji temu pending</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Siswa Perlu Perhatian -->
    @if($siswaPerhatian->count() > 0)
    <div class="bg-white rounded-lg shadow-sm border border-red-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-red-200 bg-red-50">
            <h3 class="text-sm font-bold text-red-800 flex items-center gap-2">
                <span class="material-symbols-outlined !text-base">warning</span>
                Siswa Perlu Perhatian Khusus
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-700">Siswa</th>
                        <th class="px-4 py-2 text-left text-xs font-bold text-gray-700">Kelas</th>
                        <th class="px-4 py-2 text-center text-xs font-bold text-gray-700">Total Poin</th>
                        <th class="px-4 py-2 text-center text-xs font-bold text-gray-700">Jumlah Kasus</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($siswaPerhatian as $item)
                    <tr class="hover:bg-red-50">
                        <td class="px-4 py-2 text-sm font-semibold text-gray-800">{{ $item->student->nama_lengkap }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $item->student->classRoom->nama_kelas ?? '-' }}</td>
                        <td class="px-4 py-2 text-center">
                            <span class="px-2 py-0.5 bg-red-100 text-red-800 text-xs font-bold rounded-full">{{ $item->total_poin }}</span>
                        </td>
                        <td class="px-4 py-2 text-center text-sm text-gray-600">{{ $item->total_kasus }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
