@extends('layouts.app')

@section('title', 'Approval Jadwal')
@section('page-title', 'Persetujuan Jadwal Pelajaran')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Persetujuan Jadwal Pelajaran</h2>
        <p class="text-sm text-gray-500">Kepala Sekolah menyetujui jadwal yang telah disusun oleh Waka Kurikulum</p>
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

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-gray-50 rounded-lg shadow p-4 text-center border">
            <p class="text-2xl font-bold text-gray-700">{{ $stats['draft'] ?? 0 }}</p>
            <p class="text-xs text-gray-500">Draft</p>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4 text-center border border-yellow-200">
            <p class="text-2xl font-bold text-yellow-700">{{ $stats['published'] ?? 0 }}</p>
            <p class="text-xs text-yellow-600">Menunggu Approval</p>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4 text-center border border-green-200">
            <p class="text-2xl font-bold text-green-700">
                {{ \App\Models\Schedule::where('academic_year_id', $academicYearId)->whereNotNull('approved_by')->count() }}
            </p>
            <p class="text-xs text-green-600">Disetujui</p>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4 text-center border border-blue-200">
            <p class="text-2xl font-bold text-blue-700">
                {{ array_sum($stats) }}
            </p>
            <p class="text-xs text-blue-600">Total Jadwal</p>
        </div>
    </div>

    {{-- Approval Action --}}
    @php
        $pendingCount = \App\Models\Schedule::where('academic_year_id', $academicYearId)
            ->where('status', 'published')
            ->whereNull('approved_by')
            ->count();
    @endphp

    @if($pendingCount > 0)
        <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-6">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 bg-yellow-200 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-yellow-800 text-lg">{{ $pendingCount }} Jadwal Menunggu Persetujuan</h3>
                    <p class="text-sm text-yellow-700 mt-1">
                        Jadwal telah disusun oleh Waka Kurikulum 
                        @if($submittedSchedules && $submittedSchedules->publisher)
                            ({{ $submittedSchedules->publisher->nama_lengkap }})
                        @endif
                        dan menunggu persetujuan Kepala Sekolah.
                    </p>

                    <div class="mt-4 flex gap-3">
                        {{-- Approve --}}
                        <form method="POST" action="{{ route('akademik.schedule-approval.approve') }}" 
                              onsubmit="return confirm('Setujui semua jadwal yang telah disusun?')">
                            @csrf
                            <input type="hidden" name="academic_year_id" value="{{ $academicYearId }}">
                            <div class="flex items-center gap-2">
                                <input type="text" name="notes" placeholder="Catatan (opsional)..." 
                                       class="rounded-lg border-gray-300 text-sm w-64">
                                <button type="submit" class="px-6 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700">
                                    ✓ Setujui Jadwal
                                </button>
                            </div>
                        </form>

                        {{-- Reject --}}
                        <form method="POST" action="{{ route('akademik.schedule-approval.reject') }}"
                              onsubmit="return confirm('Tolak jadwal? Jadwal akan dikembalikan ke draft.')">
                            @csrf
                            <input type="hidden" name="academic_year_id" value="{{ $academicYearId }}">
                            <div class="flex items-center gap-2">
                                <input type="text" name="notes" placeholder="Alasan penolakan *" required
                                       class="rounded-lg border-red-300 text-sm w-64">
                                <button type="submit" class="px-6 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700">
                                    ✗ Tolak
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
            <svg class="mx-auto h-12 w-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-green-800">Tidak ada jadwal yang menunggu persetujuan</h3>
            <p class="mt-1 text-sm text-green-600">Semua jadwal sudah disetujui atau masih dalam tahap penyusunan.</p>
        </div>
    @endif
</div>
@endsection
