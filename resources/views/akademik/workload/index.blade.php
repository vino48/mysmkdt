@extends('layouts.app')

@section('title', 'Alokasi Jam Mengajar')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Alokasi Jam Mengajar</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola alokasi jam mengajar guru per mata pelajaran</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('akademik.workload.export') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                <span class="material-symbols-outlined text-lg">download</span>
                Export Excel
            </a>
            <a href="{{ route('akademik.workload.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-primary text-white rounded-lg text-sm font-medium hover:bg-blue-800 transition-colors">
                <span class="material-symbols-outlined text-lg">add</span>
                Tambah Alokasi
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Alokasi</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ $summary['total'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-brand-primary text-2xl">assignment</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Draft</p>
                    <p class="text-2xl font-bold text-gray-600 mt-2">{{ $summary['draft'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-gray-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-gray-400 text-2xl">edit_note</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Diajukan</p>
                    <p class="text-2xl font-bold text-yellow-600 mt-2">{{ $summary['submitted'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-yellow-500 text-2xl">schedule_send</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Aktif</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">{{ $summary['active'] ?? 0 }}</p>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-500 text-2xl">check_circle</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <form method="GET" action="{{ route('akademik.workload.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Akademik</label>
                <select name="academic_year_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ request('academic_year_id') == $year->id ? 'selected' : '' }}>
                            {{ $year->tahun_ajaran }} - Semester {{ $year->semester }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Guru</label>
                <select name="teacher_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Guru</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Diajukan</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-brand-primary text-white rounded-lg text-sm font-medium hover:bg-blue-800 transition-colors">
                    Filter
                </button>
                <a href="{{ route('akademik.workload.index') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Guru</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Jam/Minggu</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($allocations as $allocation)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-brand-primary rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr($allocation->teacher->name, 0, 2) }}
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $allocation->teacher->name }}</p>
                                    <p class="text-xs text-gray-500">NIP: {{ $allocation->teacher->nip ?? $allocation->teacher->nuptk ?? $allocation->teacher->nrg ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-gray-900">{{ $allocation->subject->name }}</p>
                            <p class="text-xs text-gray-500">{{ $allocation->subject->code }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-900">{{ $allocation->classRoom->name }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-12 h-12 bg-blue-50 text-brand-primary font-bold text-lg rounded-lg">
                                {{ $allocation->hours_per_week }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($allocation->status === 'draft')
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full">
                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span>
                                    Draft
                                </span>
                            @elseif($allocation->status === 'submitted')
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full">
                                    <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full"></span>
                                    Diajukan
                                </span>
                            @elseif($allocation->status === 'approved')
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full"></span>
                                    Disetujui
                                </span>
                            @elseif($allocation->status === 'active')
                                <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                                    Aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('akademik.workload.edit', $allocation->id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </a>
                                
                                @if($allocation->status === 'draft')
                                <form action="{{ route('akademik.workload.submit', $allocation->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Ajukan">
                                        <span class="material-symbols-outlined text-lg">send</span>
                                    </button>
                                </form>
                                @endif

                                @if($allocation->status === 'submitted' && auth()->user()->hasRole('waka_kurikulum'))
                                <form action="{{ route('akademik.workload.approve', $allocation->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition-colors" title="Setujui">
                                        <span class="material-symbols-outlined text-lg">check_circle</span>
                                    </button>
                                </form>
                                @endif

                                @if($allocation->status === 'approved' && auth()->user()->hasRole('waka_kurikulum'))
                                <form action="{{ route('akademik.workload.activate', $allocation->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Aktifkan">
                                        <span class="material-symbols-outlined text-lg">play_circle</span>
                                    </button>
                                </form>
                                @endif

                                <form action="{{ route('akademik.workload.destroy', $allocation->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined text-gray-400 text-3xl">inbox</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Belum ada data alokasi</p>
                                    <p class="text-xs text-gray-500 mt-1">Klik tombol "Tambah Alokasi" untuk memulai</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($allocations->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $allocations->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
