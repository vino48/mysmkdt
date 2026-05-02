@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Absensi Mengajar</h1>
            <p class="text-gray-400 text-xs mt-1">{{ $hari }}, {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</p>
        </div>
        <form method="GET" class="flex gap-2">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="px-3 py-2 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#033E8C]">
            <button type="submit" class="px-4 py-2 bg-[#033E8C] text-white rounded-lg text-xs font-semibold hover:bg-blue-700">Lihat</button>
        </form>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">error</span> {{ session('error') }}
    </div>
    @endif

    @if($schedules->count())
    <div class="space-y-3">
        @foreach($schedules as $schedule)
        @php
            $att = $attendances->get($schedule->id);
            $journal = $journals->get($schedule->id);
            $stuAtt = $studentAttendances->get($schedule->id);
            $isCheckedIn = $att && $att->status == 'hadir';
        @endphp
        <div class="bg-white border {{ $isCheckedIn ? 'border-green-200' : 'border-gray-200' }} rounded-xl p-4 hover:shadow-sm transition-all">
            <div class="flex items-center justify-between">
                {{-- Info Jadwal --}}
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 {{ $isCheckedIn ? 'bg-green-50 text-green-600' : 'bg-gray-100 text-gray-400' }} rounded-lg flex items-center justify-center font-bold text-sm">
                        {{ $schedule->jam_ke }}
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $schedule->subject->nama_mapel }}</p>
                        <p class="text-[10px] text-gray-400">
                            {{ $schedule->classRoom->nama_kelas }} • {{ substr($schedule->jam_mulai, 0, 5) }}-{{ substr($schedule->jam_selesai, 0, 5) }}
                            @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum']))
                            • <span class="text-gray-500">{{ $schedule->teacher->nama_lengkap }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                {{-- Status & Actions --}}
                <div class="flex items-center gap-2">
                    {{-- Status Badge --}}
                    @if($att)
                        @php $statusColors = ['hadir' => 'bg-green-50 text-green-600', 'izin' => 'bg-blue-50 text-blue-600', 'sakit' => 'bg-purple-50 text-purple-600', 'kosong' => 'bg-red-50 text-red-600']; @endphp
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $statusColors[$att->status] ?? '' }}">{{ $att->status }}</span>
                    @else
                        <span class="px-2 py-0.5 rounded bg-gray-100 text-gray-400 text-[10px] font-bold">Belum</span>
                    @endif

                    {{-- Checklist icons --}}
                    <div class="flex gap-1">
                        @if($journal)
                        <span class="w-5 h-5 bg-green-50 text-green-500 rounded flex items-center justify-center" title="Jurnal sudah diisi">
                            <span class="material-symbols-outlined !text-xs">edit_note</span>
                        </span>
                        @endif
                        @if($stuAtt && $stuAtt->count())
                        <span class="w-5 h-5 bg-blue-50 text-blue-500 rounded flex items-center justify-center" title="Absensi siswa sudah diisi">
                            <span class="material-symbols-outlined !text-xs">fact_check</span>
                        </span>
                        @endif
                    </div>

                    {{-- Action Buttons --}}
                    @if(!$att)
                        {{-- Belum check-in --}}
                        <form method="POST" action="{{ route('attendance-teaching.checkin') }}" class="inline">
                            @csrf
                            <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                            <button class="px-3 py-1.5 bg-green-50 text-green-700 rounded-lg text-[10px] font-bold hover:bg-green-100 transition-colors">
                                ✓ Hadir
                            </button>
                        </form>
                    @elseif($isCheckedIn)
                        {{-- Sudah check-in: tampilkan link jurnal & absensi --}}
                        <div class="flex gap-1">
                            @if(!$journal)
                            <a href="{{ route('journals.create') }}?schedule_id={{ $schedule->id }}" class="px-2 py-1 bg-amber-50 text-amber-700 rounded text-[10px] font-bold hover:bg-amber-100">Jurnal</a>
                            @endif
                            @if(!$stuAtt || !$stuAtt->count())
                            <a href="{{ route('student-attendance.index') }}?class_id={{ $schedule->class_id }}&tanggal={{ $tanggal }}&schedule_id={{ $schedule->id }}" class="px-2 py-1 bg-blue-50 text-blue-700 rounded text-[10px] font-bold hover:bg-blue-100">Absensi</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            {{-- Admin/Waka: bisa set status manual --}}
            @if(auth()->user()->hasAnyRole(['super_admin','waka_kurikulum']) && !$isCheckedIn)
            <div class="mt-3 pt-3 border-t border-gray-100">
                <form method="POST" action="{{ route('attendance-teaching.update-status') }}" class="flex items-center gap-2">
                    @csrf
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                    <select name="status" class="px-2 py-1 border border-gray-200 rounded text-[10px] focus:outline-none focus:border-[#033E8C]">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="kosong">Kosong/Tidak Hadir</option>
                    </select>
                    <input type="text" name="keterangan" placeholder="Keterangan..." class="px-2 py-1 border border-gray-200 rounded text-[10px] focus:outline-none focus:border-[#033E8C] flex-1">
                    <button class="px-3 py-1 bg-gray-100 text-gray-600 rounded text-[10px] font-bold hover:bg-gray-200">Set</button>
                </form>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl p-8 text-center text-gray-400 text-xs">
        Tidak ada jadwal untuk hari {{ $hari }} ({{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}).
    </div>
    @endif
</div>
@endsection
