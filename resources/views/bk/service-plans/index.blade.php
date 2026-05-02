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
            <p class="text-sm text-gray-600 mt-1">Kelola rencana pelayanan bimbingan konseling</p>
        </div>
        <a href="{{ route('bk.service-plans.create') }}" class="px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white text-sm font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
            <span class="material-symbols-outlined !text-base">add</span>
            Tambah RPL
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul RPL..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
            <select name="service_type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Jenis Layanan</option>
                <option value="orientation" {{ request('service_type') == 'orientation' ? 'selected' : '' }}>Orientasi</option>
                <option value="information" {{ request('service_type') == 'information' ? 'selected' : '' }}>Informasi</option>
                <option value="placement" {{ request('service_type') == 'placement' ? 'selected' : '' }}>Penempatan</option>
                <option value="learning" {{ request('service_type') == 'learning' ? 'selected' : '' }}>Pembelajaran</option>
                <option value="counseling" {{ request('service_type') == 'counseling' ? 'selected' : '' }}>Konseling</option>
            </select>
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-transparent text-sm">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-brand-primary text-white text-sm font-semibold rounded-lg hover:bg-brand-secondary transition-colors flex items-center justify-center gap-2">
                <span class="material-symbols-outlined !text-base">search</span>
                Filter
            </button>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Total RPL</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $servicePlans->total() }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-blue-600">assignment</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Draft</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $servicePlans->where('status', 'draft')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-gray-600">edit_note</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Aktif</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $servicePlans->where('status', 'active')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-600 font-semibold uppercase">Selesai</p>
                    <p class="text-2xl font-bold text-gray-800 mt-1">{{ $servicePlans->where('status', 'completed')->count() }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-purple-600">task_alt</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Judul RPL</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Jenis Layanan</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Periode</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Target</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($servicePlans as $plan)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <p class="text-sm font-semibold text-gray-800">{{ $plan->title }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($plan->description, 60) }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                @if($plan->service_type == 'orientation') bg-blue-100 text-blue-800
                                @elseif($plan->service_type == 'information') bg-cyan-100 text-cyan-800
                                @elseif($plan->service_type == 'placement') bg-purple-100 text-purple-800
                                @elseif($plan->service_type == 'learning') bg-green-100 text-green-800
                                @else bg-yellow-100 text-yellow-800
                                @endif">
                                {{ ucfirst($plan->service_type) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($plan->start_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($plan->end_date)->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $plan->target_audience }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                @if($plan->status == 'draft') bg-gray-100 text-gray-800
                                @elseif($plan->status == 'active') bg-green-100 text-green-800
                                @else bg-purple-100 text-purple-800
                                @endif">
                                {{ ucfirst($plan->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('bk.service-plans.edit', $plan) }}" class="text-brand-primary hover:text-brand-secondary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined !text-lg">edit</span>
                                </a>
                                <form action="{{ route('bk.service-plans.destroy', $plan) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus RPL ini?')">
                                    @csrf
                                    @method('DELETE')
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
                            <span class="material-symbols-outlined text-4xl text-gray-300">assignment</span>
                            <p class="mt-2">Belum ada data RPL</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($servicePlans->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $servicePlans->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
