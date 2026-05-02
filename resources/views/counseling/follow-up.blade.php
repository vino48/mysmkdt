@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">Kasus Perlu Follow-Up</h1>
            <p class="text-gray-400 text-xs mt-1">{{ $openCases->count() }} kasus masih terbuka</p>
        </div>
        <a href="{{ route('counseling.recap') }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-semibold hover:bg-gray-50">← Rekap</a>
    </div>

    <div class="space-y-3">
        @forelse($openCases as $case)
        @php $daysSince = \Carbon\Carbon::parse($case->tanggal)->diffInDays(now()); @endphp
        <div class="bg-white border {{ $daysSince > 7 ? 'border-red-200' : 'border-gray-200' }} rounded-xl p-4">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 {{ $daysSince > 7 ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600' }} rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined !text-lg">{{ $daysSince > 7 ? 'warning' : 'schedule' }}</span>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">{{ $case->student->nama_lengkap }}</p>
                        <p class="text-[10px] text-gray-400">{{ $case->student->classRoom->nama_kelas ?? '-' }} • {{ $case->tanggal->format('d M Y') }} ({{ $daysSince }} hari lalu)</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $case->status == 'open' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600' }}">{{ str_replace('_', ' ', $case->status) }}</span>
                    <a href="{{ route('counseling.edit', $case) }}" class="px-2 py-1 bg-[#1d63ed] text-white rounded text-[10px] font-bold hover:bg-blue-700">Update</a>
                </div>
            </div>
            <div class="mt-2 ml-12">
                <p class="text-xs text-gray-600"><span class="font-semibold text-gray-500">Masalah:</span> {{ Str::limit($case->permasalahan, 120) }}</p>
                @if($case->tindak_lanjut)
                <p class="text-xs text-gray-500 mt-1"><span class="font-semibold">Rencana:</span> {{ $case->tindak_lanjut }}</p>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-green-50 border border-green-200 rounded-xl p-8 text-center">
            <span class="material-symbols-outlined text-green-400 !text-4xl mb-2">check_circle</span>
            <p class="text-sm font-bold text-green-700">Semua kasus sudah ditangani!</p>
            <p class="text-xs text-green-500">Tidak ada kasus yang perlu follow-up.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection
