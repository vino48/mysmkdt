@extends('layouts.app')

@section('title', 'Konseling - Sesi')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">chat</span>
                Sesi Konseling
            </h1>
            <p class="text-sm text-gray-600 mt-1">Catatan sesi konseling individual, kelompok & klasikal</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('export.bk-sessions', request()->query()) }}" class="px-3 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition-colors flex items-center gap-1" title="Export Excel">
                <span class="material-symbols-outlined !text-base">table_chart</span>
                Excel
            </a>
            <a href="{{ route('pdf.bk-sessions', request()->query()) }}" class="px-3 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition-colors flex items-center gap-1" title="Export PDF">
                <span class="material-symbols-outlined !text-base">picture_as_pdf</span>
                PDF
            </a>
            <a href="{{ route('bk.sessions.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
                <span class="material-symbols-outlined !text-base">add</span>
                Catat Sesi Baru
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama siswa..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
            <select name="jenis" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Jenis</option>
                <option value="individual" {{ request('jenis') == 'individual' ? 'selected' : '' }}>Individual</option>
                <option value="kelompok" {{ request('jenis') == 'kelompok' ? 'selected' : '' }}>Kelompok</option>
                <option value="klasikal" {{ request('jenis') == 'klasikal' ? 'selected' : '' }}>Klasikal</option>
                <option value="home_visit" {{ request('jenis') == 'home_visit' ? 'selected' : '' }}>Home Visit</option>
            </select>
            <select name="bidang" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Bidang</option>
                <option value="pribadi" {{ request('bidang') == 'pribadi' ? 'selected' : '' }}>Pribadi</option>
                <option value="sosial" {{ request('bidang') == 'sosial' ? 'selected' : '' }}>Sosial</option>
                <option value="belajar" {{ request('bidang') == 'belajar' ? 'selected' : '' }}>Belajar</option>
                <option value="karir" {{ request('bidang') == 'karir' ? 'selected' : '' }}>Karir</option>
            </select>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Status</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="lanjut" {{ request('status') == 'lanjut' ? 'selected' : '' }}>Lanjut</option>
                <option value="rujuk" {{ request('status') == 'rujuk' ? 'selected' : '' }}>Rujuk</option>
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
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Konselor</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Bidang</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Permasalahan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($sessions as $session)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $session->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800">{{ $session->student->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ $session->student->classRoom->nama_kelas ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $session->counselor->nama_lengkap ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                @if($session->jenis == 'individual') bg-blue-100 text-blue-800
                                @elseif($session->jenis == 'kelompok') bg-purple-100 text-purple-800
                                @elseif($session->jenis == 'klasikal') bg-cyan-100 text-cyan-800
                                @else bg-orange-100 text-orange-800
                                @endif">{{ ucfirst(str_replace('_', ' ', $session->jenis)) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">{{ ucfirst($session->bidang) }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-[200px] truncate">{{ $session->permasalahan }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                @if($session->status == 'selesai') bg-green-100 text-green-800
                                @elseif($session->status == 'lanjut') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif">{{ ucfirst($session->status) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('bk.sessions.edit', $session) }}" class="text-brand-primary hover:text-brand-secondary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined !text-lg">edit</span>
                                </a>
                                <form action="{{ route('bk.sessions.destroy', $session) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus sesi ini?')">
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
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            <span class="material-symbols-outlined text-4xl text-gray-300">chat</span>
                            <p class="mt-2">Belum ada data sesi konseling</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sessions->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">{{ $sessions->links() }}</div>
        @endif
    </div>
</div>
@endsection
