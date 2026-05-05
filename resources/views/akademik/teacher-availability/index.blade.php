@extends('layouts.app')

@section('title', 'Kesanggupan Mengajar')
@section('page-title', 'Kesanggupan Mengajar')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Dashboard Kesanggupan Mengajar</h2>
            <p class="text-sm text-gray-500">Kelola surat kesanggupan mengajar dari semua guru</p>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="flex items-center gap-4">
            <label class="text-sm font-medium text-gray-700">Tahun Ajaran:</label>
            <select name="academic_year_id" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm">
                @foreach($academicYears as $ay)
                    <option value="{{ $ay->id }}" {{ $academicYearId == $ay->id ? 'selected' : '' }}>
                        {{ $ay->tahun_ajaran }} - Semester {{ $ay->semester }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white rounded-lg shadow p-4 text-center">
            <p class="text-2xl font-bold text-gray-800">{{ $availabilities->count() + $teachersWithoutAvailability->count() }}</p>
            <p class="text-xs text-gray-500">Total Guru</p>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4 text-center border border-green-200">
            <p class="text-2xl font-bold text-green-700">{{ $availabilities->where('status', 'approved')->count() }}</p>
            <p class="text-xs text-green-600">Disetujui</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4 text-center border border-yellow-200">
            <p class="text-2xl font-bold text-yellow-700">{{ $availabilities->where('status', 'submitted')->count() }}</p>
            <p class="text-xs text-yellow-600">Menunggu</p>
        </div>
        <div class="bg-gray-50 rounded-lg shadow p-4 text-center border border-gray-200">
            <p class="text-2xl font-bold text-gray-700">{{ $availabilities->where('status', 'draft')->count() }}</p>
            <p class="text-xs text-gray-600">Draft</p>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4 text-center border border-red-200">
            <p class="text-2xl font-bold text-red-700">{{ $teachersWithoutAvailability->count() }}</p>
            <p class="text-xs text-red-600">Belum Mengisi</p>
        </div>
    </div>

    {{-- Bulk Actions --}}
    @if($availabilities->where('status', 'submitted')->count() > 0)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <form method="POST" action="{{ route('akademik.teacher-availability.bulk-approve') }}">
                @csrf
                <div class="flex items-center justify-between">
                    <p class="text-sm text-yellow-800">
                        <strong>{{ $availabilities->where('status', 'submitted')->count() }}</strong> kesanggupan menunggu persetujuan
                    </p>
                    <div class="flex gap-2">
                        @foreach($availabilities->where('status', 'submitted') as $a)
                            <input type="hidden" name="ids[]" value="{{ $a->id }}">
                        @endforeach
                        <button type="submit" class="px-4 py-2 text-sm bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Setujui Semua
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Guru</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Kode</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Hari Bersedia</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Total Slot</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($availabilities as $availability)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $availability->teacher->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ $availability->teacher->jabatan ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-center font-mono">{{ $availability->teacher->kode_guru ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="font-semibold {{ $availability->total_days_available >= 4 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $availability->total_days_available }}/6
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">{{ $availability->total_slots_available }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full 
                                {{ $availability->status == 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $availability->status == 'submitted' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $availability->status == 'draft' ? 'bg-gray-100 text-gray-700' : '' }}
                                {{ $availability->status == 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                {{ $availability->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('akademik.teacher-availability.show', $availability) }}" 
                                   class="text-blue-600 hover:text-blue-800 text-xs">Detail</a>
                                @if($availability->status == 'submitted')
                                    <form method="POST" action="{{ route('akademik.teacher-availability.approve', $availability) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="text-green-600 hover:text-green-800 text-xs">Setujui</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach

                {{-- Guru yang belum mengisi --}}
                @foreach($teachersWithoutAvailability as $teacher)
                    <tr class="hover:bg-gray-50 bg-red-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-800">{{ $teacher->nama_lengkap }}</p>
                            <p class="text-xs text-gray-500">{{ $teacher->jabatan ?? '-' }}</p>
                        </td>
                        <td class="px-4 py-3 text-center font-mono">{{ $teacher->kode_guru ?? '-' }}</td>
                        <td class="px-4 py-3 text-center text-gray-400">-</td>
                        <td class="px-4 py-3 text-center text-gray-400">-</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">Belum Mengisi</span>
                        </td>
                        <td class="px-4 py-3 text-center text-gray-400">-</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
