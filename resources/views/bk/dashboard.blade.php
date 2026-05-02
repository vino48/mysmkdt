@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-800 tracking-tight">Dashboard BK</h1>
        <p class="text-gray-400 text-xs mt-1">Pusat layanan Bimbingan & Konseling</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-8">
        <div class="bg-white border border-gray-200 rounded-xl p-3 text-center">
            <span class="material-symbols-outlined text-blue-500 !text-xl">psychology</span>
            <p class="text-xl font-bold text-slate-800 mt-1">{{ $stats['sesi_bulan_ini'] }}</p>
            <p class="text-[9px] text-gray-400 uppercase font-semibold">Sesi Bulan Ini</p>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-center">
            <span class="material-symbols-outlined text-amber-500 !text-xl">schedule</span>
            <p class="text-xl font-bold text-amber-600 mt-1">{{ $stats['appointment_pending'] }}</p>
            <p class="text-[9px] text-amber-500 uppercase font-semibold">Janji Pending</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-xl p-3 text-center">
            <span class="material-symbols-outlined text-purple-500 !text-xl">send</span>
            <p class="text-xl font-bold text-purple-600 mt-1">{{ $stats['rujukan_aktif'] }}</p>
            <p class="text-[9px] text-purple-500 uppercase font-semibold">Rujukan Aktif</p>
        </div>
        <div class="bg-green-50 border border-green-200 rounded-xl p-3 text-center">
            <span class="material-symbols-outlined text-green-500 !text-xl">description</span>
            <p class="text-xl font-bold text-green-600 mt-1">{{ $stats['rpl_aktif'] }}</p>
            <p class="text-[9px] text-green-500 uppercase font-semibold">RPL Aktif</p>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-xl p-3 text-center">
            <span class="material-symbols-outlined text-red-500 !text-xl">warning</span>
            <p class="text-xl font-bold text-red-600 mt-1">{{ $stats['kasus_open'] }}</p>
            <p class="text-[9px] text-red-500 uppercase font-semibold">Kasus Open</p>
        </div>
        <div class="bg-orange-50 border border-orange-200 rounded-xl p-3 text-center">
            <span class="material-symbols-outlined text-orange-500 !text-xl">visibility</span>
            <p class="text-xl font-bold text-orange-600 mt-1">{{ $stats['siswa_monitoring'] }}</p>
            <p class="text-[9px] text-orange-500 uppercase font-semibold">Monitoring</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Sesi Terbaru -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Sesi Konseling Terbaru</h3>
                <a href="{{ route('bk.sessions.index') }}" class="text-[#033E8C] text-[10px] font-bold hover:underline">Lihat Semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($recentSessions as $s)
                <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                    <div>
                        <p class="text-xs font-semibold text-slate-800">{{ $s->student->nama_lengkap ?? '-' }}</p>
                        <p class="text-[9px] text-gray-400">{{ $s->tanggal->format('d M Y') }} • {{ ucfirst($s->jenis) }} • {{ ucfirst($s->bidang) }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded text-[9px] font-bold {{ $s->status == 'selesai' ? 'bg-green-50 text-green-600' : ($s->status == 'lanjut' ? 'bg-amber-50 text-amber-600' : 'bg-red-50 text-red-600') }}">{{ ucfirst($s->status) }}</span>
                </div>
                @empty
                <p class="text-xs text-gray-400 text-center py-4">Belum ada sesi.</p>
                @endforelse
            </div>
        </div>

        <!-- Janji Temu Mendatang -->
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Janji Temu Mendatang</h3>
                <a href="{{ route('bk.appointments.index') }}" class="text-[#033E8C] text-[10px] font-bold hover:underline">Lihat Semua →</a>
            </div>
            <div class="space-y-2">
                @forelse($upcomingAppointments as $a)
                <div class="flex items-center justify-between p-2 bg-blue-50 rounded-lg">
                    <div>
                        <p class="text-xs font-semibold text-slate-800">{{ $a->student->nama_lengkap ?? '-' }}</p>
                        <p class="text-[9px] text-gray-500">{{ $a->tanggal->format('d M Y') }} pukul {{ $a->jam }} — {{ $a->keperluan }}</p>
                    </div>
                    <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-700 text-[9px] font-bold">Approved</span>
                </div>
                @empty
                <p class="text-xs text-gray-400 text-center py-4">Tidak ada janji temu mendatang.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Siswa Perlu Perhatian -->
    @if($siswaPerhatian->count())
    <div class="bg-white border border-red-200 rounded-xl p-5 mb-8">
        <h3 class="text-xs font-bold text-red-500 uppercase tracking-widest mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">priority_high</span> Siswa Perlu Perhatian (Poin Pelanggaran Tinggi)
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
            @foreach($siswaPerhatian as $sp)
            <div class="flex items-center justify-between p-2 bg-red-50 rounded-lg">
                <div>
                    <p class="text-xs font-semibold text-slate-800">{{ $sp->student->nama_lengkap ?? '-' }}</p>
                    <p class="text-[9px] text-gray-400">{{ $sp->student->classRoom->nama_kelas ?? '-' }} • {{ $sp->total_kasus }} kasus</p>
                </div>
                <span class="px-2 py-0.5 rounded bg-red-100 text-red-700 text-[10px] font-bold">{{ $sp->total_poin }} poin</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Pending Appointments -->
    @if($pendingAppointments->count())
    <div class="bg-white border border-amber-200 rounded-xl p-5">
        <h3 class="text-xs font-bold text-amber-500 uppercase tracking-widest mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">pending</span> Menunggu Persetujuan
        </h3>
        <div class="space-y-2">
            @foreach($pendingAppointments as $pa)
            <div class="flex items-center justify-between p-2 bg-amber-50 rounded-lg">
                <div>
                    <p class="text-xs font-semibold text-slate-800">{{ $pa->student->nama_lengkap ?? '-' }}</p>
                    <p class="text-[9px] text-gray-400">{{ $pa->tanggal->format('d M Y') }} • {{ $pa->keperluan }}</p>
                </div>
                <div class="flex gap-1">
                    <form method="POST" action="{{ route('bk.appointments.update-status', $pa) }}" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="approved">
                        <button class="px-2 py-0.5 bg-green-50 text-green-600 rounded text-[9px] font-bold hover:bg-green-100">✓ Setujui</button>
                    </form>
                    <form method="POST" action="{{ route('bk.appointments.update-status', $pa) }}" class="inline">
                        @csrf
                        <input type="hidden" name="status" value="declined">
                        <button class="px-2 py-0.5 bg-red-50 text-red-600 rounded text-[9px] font-bold hover:bg-red-100">✗ Tolak</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
