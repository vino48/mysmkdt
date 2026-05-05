@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Perangkat Ajar</h1>
        <p class="text-gray-600 mt-1">Kelola Capaian Pembelajaran, Tujuan Pembelajaran, ATP, Modul Ajar, dan KKTP</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- CP Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Capaian Pembelajaran</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['cp_total'] }}</p>
                    <p class="text-green-600 text-xs mt-1">{{ $stats['cp_approved'] }} Disetujui</p>
                </div>
                <span class="material-symbols-outlined text-blue-500 text-5xl">school</span>
            </div>
        </div>

        <!-- TP Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Tujuan Pembelajaran</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['tp_total'] }}</p>
                    <p class="text-green-600 text-xs mt-1">{{ $stats['tp_approved'] }} Disetujui</p>
                </div>
                <span class="material-symbols-outlined text-green-500 text-5xl">target</span>
            </div>
        </div>

        <!-- ATP Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Alur Tujuan Pembelajaran</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['atp_total'] }}</p>
                </div>
                <span class="material-symbols-outlined text-purple-500 text-5xl">timeline</span>
            </div>
        </div>

        <!-- Modul Ajar Card -->
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Modul Ajar</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['modul_total'] }}</p>
                </div>
                <span class="material-symbols-outlined text-orange-500 text-5xl">book</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Recent CP -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Capaian Pembelajaran Terbaru</h2>
                    <a href="{{ route('akademik.perangkat-ajar.cp.index') }}" class="text-blue-600 hover:text-blue-700 text-sm">Lihat Semua</a>
                </div>
            </div>
            <div class="p-6">
                @if($recentCP->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentCP as $cp)
                        <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition">
                            <span class="material-symbols-outlined text-blue-500 mt-1">school</span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800 truncate">{{ $cp->element }}</p>
                                <p class="text-xs text-gray-600">{{ $cp->subject->nama_mapel }} - Fase {{ $cp->phase }}</p>
                                <div class="flex items-center space-x-2 mt-1">
                                    @if($cp->status === 'approved')
                                        <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded">Disetujui</span>
                                    @elseif($cp->status === 'rejected')
                                        <span class="px-2 py-0.5 text-xs bg-red-100 text-red-800 rounded">Ditolak</span>
                                    @elseif($cp->status === 'submitted')
                                        <span class="px-2 py-0.5 text-xs bg-yellow-100 text-yellow-800 rounded">Menunggu</span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs bg-gray-100 text-gray-800 rounded">Draft</span>
                                    @endif
                                    <span class="text-xs text-gray-500">{{ $cp->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <span class="material-symbols-outlined text-gray-300 text-6xl">inbox</span>
                        <p class="text-gray-500 mt-2">Belum ada data</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent TP -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-gray-800">Tujuan Pembelajaran Terbaru</h2>
                    <a href="{{ route('akademik.perangkat-ajar.tp.index') }}" class="text-blue-600 hover:text-blue-700 text-sm">Lihat Semua</a>
                </div>
            </div>
            <div class="p-6">
                @if($recentTP->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentTP as $tp)
                        <div class="flex items-start space-x-3 p-3 hover:bg-gray-50 rounded-lg transition">
                            <span class="material-symbols-outlined text-green-500 mt-1">target</span>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800">{{ $tp->code }}</p>
                                <p class="text-xs text-gray-600 line-clamp-2">{{ $tp->description }}</p>
                                <div class="flex items-center space-x-2 mt-1">
                                    @if($tp->status === 'approved')
                                        <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded">Disetujui</span>
                                    @elseif($tp->status === 'rejected')
                                        <span class="px-2 py-0.5 text-xs bg-red-100 text-red-800 rounded">Ditolak</span>
                                    @elseif($tp->status === 'submitted')
                                        <span class="px-2 py-0.5 text-xs bg-yellow-100 text-yellow-800 rounded">Menunggu</span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs bg-gray-100 text-gray-800 rounded">Draft</span>
                                    @endif
                                    <span class="text-xs text-gray-500">{{ $tp->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <span class="material-symbols-outlined text-gray-300 text-6xl">inbox</span>
                        <p class="text-gray-500 mt-2">Belum ada data</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Menu Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <a href="{{ route('akademik.perangkat-ajar.cp.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition group">
            <div class="flex items-center space-x-4">
                <div class="bg-blue-100 p-3 rounded-lg group-hover:bg-blue-200 transition">
                    <span class="material-symbols-outlined text-blue-600 text-3xl">school</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Capaian Pembelajaran</h3>
                    <p class="text-sm text-gray-600">Kelola CP</p>
                </div>
            </div>
        </a>

        <a href="{{ route('akademik.perangkat-ajar.tp.index') }}" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition group">
            <div class="flex items-center space-x-4">
                <div class="bg-green-100 p-3 rounded-lg group-hover:bg-green-200 transition">
                    <span class="material-symbols-outlined text-green-600 text-3xl">target</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Tujuan Pembelajaran</h3>
                    <p class="text-sm text-gray-600">Kelola TP</p>
                </div>
            </div>
        </a>

        <a href="#" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition group opacity-50 cursor-not-allowed">
            <div class="flex items-center space-x-4">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <span class="material-symbols-outlined text-purple-600 text-3xl">timeline</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Alur Tujuan Pembelajaran</h3>
                    <p class="text-sm text-gray-600">Segera hadir</p>
                </div>
            </div>
        </a>

        <a href="#" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition group opacity-50 cursor-not-allowed">
            <div class="flex items-center space-x-4">
                <div class="bg-orange-100 p-3 rounded-lg">
                    <span class="material-symbols-outlined text-orange-600 text-3xl">book</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">Modul Ajar</h3>
                    <p class="text-sm text-gray-600">Segera hadir</p>
                </div>
            </div>
        </a>

        <a href="#" class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition group opacity-50 cursor-not-allowed">
            <div class="flex items-center space-x-4">
                <div class="bg-red-100 p-3 rounded-lg">
                    <span class="material-symbols-outlined text-red-600 text-3xl">grade</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800">KKTP</h3>
                    <p class="text-sm text-gray-600">Segera hadir</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
