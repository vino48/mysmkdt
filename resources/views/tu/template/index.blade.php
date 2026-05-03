@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <span class="material-symbols-outlined text-brand-primary">draft</span>
                Template Surat
            </h1>
            <p class="text-sm text-gray-500 mt-1">Kelola template surat dengan placeholder otomatis</p>
        </div>
        <a href="{{ route('tu.template.create') }}" class="px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700 flex items-center gap-2">
            <span class="material-symbols-outlined !text-sm">add</span> Buat Template
        </a>
    </div>

    <!-- Template Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($templates as $tpl)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:border-brand-primary/30 transition-all group">
            <div class="px-5 py-4">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-100 text-blue-700">{{ ucwords(str_replace('_', ' ', $tpl->kategori)) }}</span>
                        <h3 class="text-sm font-bold text-gray-800 mt-2">{{ $tpl->nama_template }}</h3>
                        <p class="text-[11px] text-gray-500 mt-0.5 font-mono">{{ $tpl->kode_template }}</p>
                    </div>
                    <span class="w-8 h-8 rounded-lg flex items-center justify-center {{ $tpl->is_active ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-400' }}">
                        <span class="material-symbols-outlined !text-lg">{{ $tpl->is_active ? 'check_circle' : 'cancel' }}</span>
                    </span>
                </div>

                <div class="mt-3 flex items-center gap-3 text-[10px] text-gray-400">
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined !text-xs">person</span>
                        Target: {{ ucfirst($tpl->target) }}
                    </span>
                    @if($tpl->placeholders && count($tpl->placeholders) > 0)
                    <span class="flex items-center gap-1">
                        <span class="material-symbols-outlined !text-xs">data_object</span>
                        {{ count($tpl->placeholders) }} placeholder
                    </span>
                    @endif
                </div>

                @if($tpl->placeholders && count($tpl->placeholders) > 0)
                <div class="mt-2 flex flex-wrap gap-1">
                    @foreach(array_slice($tpl->placeholders, 0, 5) as $ph)
                    <span class="px-1.5 py-0.5 bg-gray-100 text-gray-500 rounded text-[9px] font-mono">{!! '{' . $ph . '}' !!}</span>
                    @endforeach
                    @if(count($tpl->placeholders) > 5)
                    <span class="text-[9px] text-gray-400">+{{ count($tpl->placeholders) - 5 }} lagi</span>
                    @endif
                </div>
                @endif
            </div>

            <div class="px-5 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                <span class="text-[10px] text-gray-400">{{ $tpl->creator?->nama_lengkap ?? '-' }}</span>
                <div class="flex items-center gap-1">
                    <a href="{{ route('tu.template.edit', $tpl) }}" class="p-1.5 hover:bg-blue-100 rounded-lg text-gray-400 hover:text-blue-600" title="Edit">
                        <span class="material-symbols-outlined !text-base">edit</span>
                    </a>
                    <form method="POST" action="{{ route('tu.template.destroy', $tpl) }}" onsubmit="return confirm('Hapus template ini?')" class="inline">
                        @csrf @method('DELETE')
                        <button class="p-1.5 hover:bg-red-100 rounded-lg text-gray-400 hover:text-red-600" title="Hapus">
                            <span class="material-symbols-outlined !text-base">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <span class="material-symbols-outlined !text-4xl text-gray-300">draft</span>
            <p class="text-gray-400 mt-2">Belum ada template surat</p>
            <a href="{{ route('tu.template.create') }}" class="inline-flex items-center gap-1 mt-3 px-4 py-2 bg-brand-primary text-white rounded-lg text-xs font-semibold hover:bg-blue-700">
                <span class="material-symbols-outlined !text-sm">add</span> Buat Template Pertama
            </a>
        </div>
        @endforelse
    </div>
</div>
@endsection
