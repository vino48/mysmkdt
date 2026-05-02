{{-- 
    Reusable Print Preview Modal
    Usage: <x-print-preview :url="route('pdf.schedule')" buttonText="Cetak PDF" />
    Or with slot: <x-print-preview :url="route('pdf.schedule')"><span>Custom Button</span></x-print-preview>
--}}
@props(['id' => uniqid(), 'title' => 'Cetak Dokumen', 'url', 'buttonText' => null, 'buttonClass' => null])

<div x-data="{ open: false }">
    {{-- Trigger --}}
    <button @click="open = true" class="{{ $buttonClass ?? 'inline-flex items-center gap-1.5 px-4 py-2 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors cursor-pointer' }}">
        @if($buttonText)
            <span class="material-symbols-outlined !text-base">picture_as_pdf</span> {{ $buttonText }}
        @else
            {{ $slot }}
        @endif
    </button>

    {{-- Modal --}}
    <div x-show="open" x-transition @click.away="open = false" @keydown.escape.window="open = false"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4" style="display: none;">
        
        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        
        {{-- Modal Content --}}
        <div class="relative bg-white rounded-2xl shadow-xl w-full max-w-md p-6 z-10">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-sm text-slate-800">{{ $title }}</h3>
                <button @click="open = false" class="p-1 hover:bg-gray-100 rounded-lg">
                    <span class="material-symbols-outlined !text-lg text-gray-400">close</span>
                </button>
            </div>

            <div class="space-y-4">
                {{-- Paper Size --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Ukuran Kertas</label>
                    <div class="flex gap-2">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="paper_{{ $id }}" value="A4" checked class="peer hidden">
                            <div class="peer-checked:border-[#033E8C] peer-checked:bg-blue-50 border-2 border-gray-200 rounded-lg p-3 text-center transition-colors">
                                <span class="material-symbols-outlined !text-xl text-gray-400 peer-checked:text-[#033E8C]">description</span>
                                <p class="text-[10px] font-bold text-gray-600 mt-1">A4</p>
                                <p class="text-[9px] text-gray-400">210 × 297 mm</p>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="paper_{{ $id }}" value="F4" class="peer hidden">
                            <div class="peer-checked:border-[#033E8C] peer-checked:bg-blue-50 border-2 border-gray-200 rounded-lg p-3 text-center transition-colors">
                                <span class="material-symbols-outlined !text-xl text-gray-400">article</span>
                                <p class="text-[10px] font-bold text-gray-600 mt-1">F4/Folio</p>
                                <p class="text-[9px] text-gray-400">215 × 330 mm</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Orientation --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Orientasi</label>
                    <div class="flex gap-2">
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="orient_{{ $id }}" value="portrait" checked class="peer hidden">
                            <div class="peer-checked:border-[#033E8C] peer-checked:bg-blue-50 border-2 border-gray-200 rounded-lg p-2 text-center transition-colors">
                                <div class="w-6 h-8 border-2 border-gray-300 rounded mx-auto peer-checked:border-[#033E8C]"></div>
                                <p class="text-[10px] font-bold text-gray-600 mt-1">Portrait</p>
                            </div>
                        </label>
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="orient_{{ $id }}" value="landscape" class="peer hidden">
                            <div class="peer-checked:border-[#033E8C] peer-checked:bg-blue-50 border-2 border-gray-200 rounded-lg p-2 text-center transition-colors">
                                <div class="w-8 h-6 border-2 border-gray-300 rounded mx-auto"></div>
                                <p class="text-[10px] font-bold text-gray-600 mt-1">Landscape</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Info --}}
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-[10px] text-gray-500">
                        <span class="material-symbols-outlined !text-xs align-middle">info</span>
                        File PDF akan didownload otomatis. Buka file dan gunakan Print (Ctrl+P) untuk mencetak.
                    </p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 mt-6">
                <a href="{{ $url }}" class="flex-1 py-2.5 bg-[#033E8C] text-white rounded-lg font-bold text-xs text-center hover:bg-blue-700 transition-colors">
                    <span class="material-symbols-outlined !text-sm align-middle mr-1">download</span> Download PDF
                </a>
                <button @click="open = false" class="px-4 py-2.5 border border-gray-200 text-gray-600 rounded-lg font-bold text-xs hover:bg-gray-50 transition-colors">Batal</button>
            </div>
        </div>
    </div>
</div>
