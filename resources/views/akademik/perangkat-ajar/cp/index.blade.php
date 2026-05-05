@extends('layouts.app')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Capaian Pembelajaran (CP)</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola Capaian Pembelajaran Kurikulum Merdeka</p>
        </div>
        <a href="{{ route('akademik.perangkat-ajar.cp.create') }}" class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-brand-primary to-brand-secondary text-white rounded-lg hover:shadow-lg transition-all">
            <span class="material-symbols-outlined !text-lg">add</span>
            Tambah CP
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Mata Pelajaran</label>
                <select name="subject_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Mapel</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->nama_mapel }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Fase</label>
                <select name="phase" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Fase</option>
                    <option value="E" {{ request('phase') == 'E' ? 'selected' : '' }}>Fase E (Kelas X)</option>
                    <option value="F" {{ request('phase') == 'F' ? 'selected' : '' }}>Fase F (Kelas XI-XII)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-brand-primary text-white rounded-lg hover:bg-brand-secondary transition-colors text-sm font-semibold">
                    Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Fase</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Elemen</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Guru</th>
                        <th class="px-4 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($achievements as $achievement)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $achievement->subject->nama_mapel ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">Fase {{ $achievement->phase }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $achievement->element }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $achievement->teacher->nama_lengkap ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if($achievement->status == 'draft')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-700">Draft</span>
                            @elseif($achievement->status == 'submitted')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">Submitted</span>
                            @elseif($achievement->status == 'approved')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Approved</span>
                            @elseif($achievement->status == 'rejected')
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Rejected</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('akademik.perangkat-ajar.cp.edit', $achievement->id) }}" class="text-blue-600 hover:text-blue-800">
                                    <span class="material-symbols-outlined !text-lg">edit</span>
                                </a>
                                @if(auth()->user()->hasRole('waka_kurikulum') && $achievement->status == 'submitted')
                                <form action="{{ route('akademik.perangkat-ajar.cp.approve', $achievement->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-800">
                                        <span class="material-symbols-outlined !text-lg">check_circle</span>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('akademik.perangkat-ajar.cp.destroy', $achievement->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <span class="material-symbols-outlined !text-lg">delete</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            <span class="material-symbols-outlined !text-4xl text-gray-300">inbox</span>
                            <p class="mt-2">Belum ada data Capaian Pembelajaran</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($achievements->hasPages())
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $achievements->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
