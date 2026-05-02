@if ($paginator->hasPages())
<nav class="flex items-center justify-between">
    <p class="text-xs text-gray-400">
        Menampilkan <span class="font-semibold text-slate-800">{{ $paginator->firstItem() }}</span>-<span class="font-semibold text-slate-800">{{ $paginator->lastItem() }}</span> dari <span class="font-semibold text-slate-800">{{ $paginator->total() }}</span>
    </p>
    <div class="flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <span class="px-2.5 py-1.5 text-xs text-gray-300 rounded-lg">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="px-2.5 py-1.5 text-xs text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2.5 py-1.5 text-xs text-gray-400">...</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-2.5 py-1.5 text-xs font-bold bg-[#1d63ed] text-white rounded-lg">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="px-2.5 py-1.5 text-xs text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="px-2.5 py-1.5 text-xs text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">›</a>
        @else
            <span class="px-2.5 py-1.5 text-xs text-gray-300 rounded-lg">›</span>
        @endif
    </div>
</nav>
@endif
