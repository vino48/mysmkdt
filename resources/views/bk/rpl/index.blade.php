@extends('layouts.app')

@section('title', 'Rencana Pelayanan (RPL)')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">assignment</span>
                Rencana Pelayanan (RPL)
            </h1>
            <p class="text-sm text-gray-600 mt-1">Kelola rencana program layanan BK</p>
        </div>
        <a href="{{ route('bk.rpl.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
            <span class="material-symbols-outlined !text-base">add</span>
            Tambah RPL
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <select name="bidang" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Bidang</option>
                <option value="pribadi" {{ request('bidang') == 'pribadi' ? 'selected' : '' }}>Pribadi</option>
                <option value="sosial" {{ request('bidang') == 'sosial' ? 'selected' : '' }}>Sosial</option>
                <option value="belajar" {{ request('bidang') == 'belajar' ? 'selected' : '' }}>Belajar</option>
                <option value="karir" {{ request('bidang') == 'karir' ? 'selected' : '' }}>Karir</option>
            </select>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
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
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Judul RPL</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Layanan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Bidang</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Semester</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Sasaran</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($plans as $plan)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800">{{ $plan->judul }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($plan->tujuan, 60) }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                {{ ucfirst(str_replace('_', ' ', $plan->jenis_layanan)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">{{ ucfirst($plan->bidang) }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ ucfirst($plan->semester) }} {{ $plan->tahun_ajaran }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $plan->sasaran ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
                                @if($plan->status == 'draft') bg-gray-100 text-gray-800
                                @elseif($plan->status == 'aktif') bg-green-100 text-green-800
                                @else bg-purple-100 text-purple-800
                                @endif">{{ ucfirst($plan->status) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('bk.rpl.edit', $plan) }}" class="text-brand-primary hover:text-brand-secondary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined !text-lg">edit</span>
                                </a>
                                <form action="{{ route('bk.rpl.destroy', $plan) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus RPL ini?')">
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
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            <span class="material-symbols-outlined text-4xl text-gray-300">assignment</span>
                            <p class="mt-2">Belum ada data RPL</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($plans->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">{{ $plans->links() }}</div>
        @endif
    </div>
</div>
@endsection
