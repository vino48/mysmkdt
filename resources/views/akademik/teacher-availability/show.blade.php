@extends('layouts.app')

@section('title', 'Detail Kesanggupan - ' . $availability->teacher->nama_lengkap)
@section('page-title', 'Detail Kesanggupan Mengajar')

@section('content')
<div class="space-y-6">
    {{-- Breadcrumb --}}
    <nav class="text-sm text-gray-500">
        <a href="{{ route('akademik.teacher-availability.index') }}" class="hover:text-blue-600">Kesanggupan Mengajar</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">{{ $availability->teacher->nama_lengkap }}</span>
    </nav>

    {{-- Info Guru --}}
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-start">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $availability->teacher->nama_lengkap }}</h2>
                <p class="text-sm text-gray-500">
                    Kode Guru: {{ $availability->teacher->kode_guru ?? '-' }} | 
                    ID Kepegawaian: {{ $availability->teacher->id_kepegawaian }}
                </p>
                <p class="text-sm text-gray-500">
                    Tahun Ajaran: {{ $availability->academicYear->tahun_ajaran }} - Semester {{ $availability->academicYear->semester }}
                </p>
            </div>
            <span class="px-3 py-1 text-sm rounded-full 
                {{ $availability->status == 'approved' ? 'bg-green-100 text-green-700' : '' }}
                {{ $availability->status == 'submitted' ? 'bg-yellow-100 text-yellow-700' : '' }}
                {{ $availability->status == 'draft' ? 'bg-gray-100 text-gray-700' : '' }}
                {{ $availability->status == 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                {{ $availability->status_label }}
            </span>
        </div>
    </div>

    {{-- Tabel Ketersediaan --}}
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Jadwal Ketersediaan</h3>
        
        @php
            $slots = [1 => '07:00-07:40', 2 => '07:40-08:20', 3 => '08:20-09:00', 4 => '09:00-09:40',
                      5 => '10:00-10:40', 6 => '10:40-11:20', 7 => '11:50-12:30', 8 => '12:30-13:10'];
        @endphp

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm border">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-3 py-2 border text-left font-medium">Hari</th>
                        @foreach($slots as $num => $time)
                            <th class="px-2 py-2 border text-center font-medium">
                                <div>JP {{ $num }}</div>
                                <div class="text-[10px] text-gray-500 font-normal">{{ $time }}</div>
                            </th>
                        @endforeach
                        <th class="px-3 py-2 border text-center font-medium">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($availability->details->sortBy('day_of_week') as $detail)
                        <tr class="{{ $detail->is_available ? '' : 'bg-red-50' }}">
                            <td class="px-3 py-2 border font-medium">{{ $detail->day_name }}</td>
                            @foreach($slots as $num => $time)
                                <td class="px-2 py-2 border text-center">
                                    @if(!$detail->is_available)
                                        <span class="text-red-400">✗</span>
                                    @elseif(!$detail->available_slots || in_array($num, $detail->available_slots))
                                        <span class="text-green-600 font-bold">✓</span>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                            @endforeach
                            <td class="px-3 py-2 border text-xs text-gray-500">
                                @if(!$detail->is_available)
                                    {{ $detail->alasan ?? 'Tidak bersedia' }}
                                @else
                                    {{ $detail->formatted_slots }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex gap-4 text-sm">
            <span class="flex items-center gap-1"><span class="text-green-600 font-bold">✓</span> Bersedia</span>
            <span class="flex items-center gap-1"><span class="text-red-400">✗</span> Tidak Bersedia</span>
            <span class="flex items-center gap-1"><span class="text-gray-300">-</span> Tidak dipilih</span>
        </div>

        {{-- Summary --}}
        <div class="mt-4 p-3 bg-blue-50 rounded-lg">
            <p class="text-sm text-blue-800">
                <strong>Ringkasan:</strong> Bersedia {{ $availability->total_days_available }} hari, 
                total {{ $availability->total_slots_available }} slot tersedia
            </p>
        </div>

        {{-- Catatan Guru --}}
        @if($availability->catatan_guru)
            <div class="mt-4 p-3 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600"><strong>Catatan Guru:</strong> {{ $availability->catatan_guru }}</p>
            </div>
        @endif
    </div>

    {{-- Actions --}}
    @if($availability->status == 'submitted')
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Tindakan</h3>
            <div class="flex gap-4">
                <form method="POST" action="{{ route('akademik.teacher-availability.approve', $availability) }}">
                    @csrf
                    <button type="submit" class="px-6 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                        ✓ Setujui
                    </button>
                </form>
                <form method="POST" action="{{ route('akademik.teacher-availability.reject', $availability) }}">
                    @csrf
                    <div class="flex gap-2">
                        <input type="text" name="catatan_admin" placeholder="Alasan penolakan..." 
                               class="rounded-lg border-gray-300 text-sm w-64">
                        <button type="submit" class="px-6 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">
                            ✗ Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
