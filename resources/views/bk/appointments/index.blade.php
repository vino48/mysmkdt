@extends('layouts.app')

@section('title', 'Janji Temu')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">calendar_month</span>
                Janji Temu
            </h1>
            <p class="text-sm text-gray-600 mt-1">Kelola jadwal janji temu konseling</p>
        </div>
        <a href="{{ route('bk.appointments.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
            <span class="material-symbols-outlined !text-base">add</span>
            Buat Janji Temu
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="declined" {{ request('status') == 'declined' ? 'selected' : '' }}>Ditolak</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="tidak_hadir" {{ request('status') == 'tidak_hadir' ? 'selected' : '' }}>Tidak Hadir</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined !text-base">search</span>
                Filter
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal & Jam</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Konselor</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Keperluan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($appointments as $apt)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800">{{ $apt->tanggal->format('d/m/Y') }}</p>
                            <p class="text-xs text-gray-500">{{ $apt->jam }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800">{{ $apt->student->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ $apt->student->classRoom->nama_kelas ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $apt->counselor->nama_lengkap ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $apt->keperluan }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                @if($apt->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($apt->status == 'approved') bg-green-100 text-green-800
                                @elseif($apt->status == 'declined') bg-red-100 text-red-800
                                @elseif($apt->status == 'selesai') bg-purple-100 text-purple-800
                                @else bg-gray-100 text-gray-800
                                @endif">{{ ucfirst(str_replace('_', ' ', $apt->status)) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                @if($apt->status == 'pending')
                                <form action="{{ route('bk.appointments.update-status', $apt) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="text-green-600 hover:text-green-800 transition-colors" title="Setujui">
                                        <span class="material-symbols-outlined !text-lg">check_circle</span>
                                    </button>
                                </form>
                                <form action="{{ route('bk.appointments.update-status', $apt) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="declined">
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Tolak">
                                        <span class="material-symbols-outlined !text-lg">cancel</span>
                                    </button>
                                </form>
                                @elseif($apt->status == 'approved')
                                <form action="{{ route('bk.appointments.update-status', $apt) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit" class="text-purple-600 hover:text-purple-800 transition-colors" title="Tandai Selesai">
                                        <span class="material-symbols-outlined !text-lg">task_alt</span>
                                    </button>
                                </form>
                                <form action="{{ route('bk.appointments.update-status', $apt) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="status" value="tidak_hadir">
                                    <button type="submit" class="text-gray-600 hover:text-gray-800 transition-colors" title="Tidak Hadir">
                                        <span class="material-symbols-outlined !text-lg">person_off</span>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('bk.appointments.destroy', $apt) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined !text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <span class="material-symbols-outlined text-4xl text-gray-300">calendar_month</span>
                            <p class="mt-2">Belum ada janji temu</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($appointments->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">{{ $appointments->links() }}</div>
        @endif
    </div>
</div>
@endsection
