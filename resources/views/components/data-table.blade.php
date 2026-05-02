{{-- Reusable page wrapper for CRUD pages --}}
<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800 tracking-tight">{{ $title }}</h1>
            <p class="text-gray-400 text-xs mt-1">{{ $subtitle ?? '' }}</p>
        </div>
        @if(isset($actions))
        <div class="flex gap-2">
            {{ $actions }}
        </div>
        @endif
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined !text-lg">check_circle</span>
        {{ session('success') }}
    </div>
    @endif

    {{-- Content --}}
    {{ $slot }}
</div>
