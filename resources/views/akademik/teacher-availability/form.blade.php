@extends('layouts.app')

@section('title', 'Form Kesanggupan Mengajar')
@section('page-title', 'Surat Kesanggupan Mengajar')

@section('content')
<div class="space-y-6">
    {{-- Header Info --}}
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="font-semibold text-blue-800 mb-1">Surat Pernyataan Kesanggupan Mengajar</h3>
        <p class="text-sm text-blue-700">
            Tahun Ajaran: <strong>{{ $academicYear->tahun_ajaran }} - Semester {{ $academicYear->semester }}</strong>
        </p>
        <p class="text-sm text-blue-600 mt-1">
            ⚠️ Minimal bersedia mengajar <strong>4 hari</strong> dari 6 hari kerja (Sabtu - Kamis)
        </p>
    </div>

    {{-- Status --}}
    @if($availability->status !== 'draft')
        <div class="p-4 rounded-lg {{ $availability->status == 'approved' ? 'bg-green-50 border border-green-200' : ($availability->status == 'submitted' ? 'bg-yellow-50 border border-yellow-200' : 'bg-red-50 border border-red-200') }}">
            <p class="text-sm font-medium {{ $availability->status == 'approved' ? 'text-green-800' : ($availability->status == 'submitted' ? 'text-yellow-800' : 'text-red-800') }}">
                Status: {{ $availability->status_label }}
                @if($availability->approved_at)
                    | Disetujui: {{ $availability->approved_at->format('d/m/Y H:i') }}
                @endif
            </p>
            @if($availability->catatan_admin)
                <p class="text-sm mt-1">Catatan Admin: {{ $availability->catatan_admin }}</p>
            @endif
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('akademik.teacher-availability.store') }}" id="availabilityForm">
        @csrf
        
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Pilih Hari & Jam yang Bersedia</h3>
            
            <div class="space-y-4">
                @php
                    $days = [1 => 'Sabtu', 2 => 'Minggu', 3 => 'Senin', 4 => 'Selasa', 5 => 'Rabu', 6 => 'Kamis'];
                    $slots = [
                        1 => '07:00-07:40', 2 => '07:40-08:20', 3 => '08:20-09:00', 4 => '09:00-09:40',
                        5 => '10:00-10:40', 6 => '10:40-11:20', 7 => '11:50-12:30', 8 => '12:30-13:10'
                    ];
                @endphp

                @foreach($days as $dayNum => $dayName)
                    @php
                        $detail = $availability->details->where('day_of_week', $dayNum)->first();
                        $isAvailable = $detail ? $detail->is_available : true;
                        $availableSlots = $detail ? $detail->available_slots : null;
                    @endphp
                    
                    <div class="border rounded-lg p-4 {{ $isAvailable ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}" id="day-{{ $dayNum }}">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <input type="hidden" name="days[{{ $dayNum }}][day_of_week]" value="{{ $dayNum }}">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="days[{{ $dayNum }}][is_available]" value="1"
                                           {{ $isAvailable ? 'checked' : '' }}
                                           class="sr-only peer" onchange="toggleDay({{ $dayNum }}, this.checked)">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-green-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-600"></div>
                                </label>
                                <span class="font-semibold text-gray-800 text-lg">{{ $dayName }}</span>
                            </div>
                            <span class="text-sm {{ $isAvailable ? 'text-green-600' : 'text-red-600' }}" id="day-status-{{ $dayNum }}">
                                {{ $isAvailable ? '✓ Bersedia' : '✗ Tidak Bersedia' }}
                            </span>
                        </div>

                        {{-- Slot Selection --}}
                        <div class="slots-container {{ $isAvailable ? '' : 'hidden' }}" id="slots-{{ $dayNum }}">
                            <p class="text-xs text-gray-500 mb-2">Pilih jam yang bersedia (kosongkan semua = bersedia semua jam):</p>
                            <div class="grid grid-cols-4 md:grid-cols-8 gap-2">
                                @foreach($slots as $slotNum => $slotTime)
                                    <label class="flex flex-col items-center p-2 border rounded cursor-pointer hover:bg-green-100 transition
                                        {{ (!$availableSlots || in_array($slotNum, $availableSlots ?? [])) ? 'bg-green-100 border-green-300' : 'bg-white border-gray-200' }}">
                                        <input type="checkbox" name="days[{{ $dayNum }}][available_slots][]" value="{{ $slotNum }}"
                                               {{ (!$availableSlots || in_array($slotNum, $availableSlots ?? [])) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-green-600 mb-1">
                                        <span class="text-xs font-medium">JP {{ $slotNum }}</span>
                                        <span class="text-[10px] text-gray-500">{{ $slotTime }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Alasan tidak bersedia --}}
                        <div class="alasan-container {{ $isAvailable ? 'hidden' : '' }}" id="alasan-{{ $dayNum }}">
                            <label class="block text-sm text-gray-600 mb-1">Alasan tidak bersedia:</label>
                            <input type="text" name="days[{{ $dayNum }}][alasan]" 
                                   value="{{ $detail->alasan ?? '' }}"
                                   placeholder="Contoh: Ada kegiatan lain, mengajar di tempat lain, dll"
                                   class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Catatan --}}
            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan (opsional)</label>
                <textarea name="catatan_guru" rows="3" class="w-full rounded-lg border-gray-300 text-sm"
                          placeholder="Catatan tambahan untuk Waka Kurikulum...">{{ $availability->catatan_guru }}</textarea>
            </div>

            {{-- Actions --}}
            <div class="flex justify-between items-center mt-6 pt-4 border-t">
                <p class="text-sm text-gray-500" id="dayCount">
                    Hari bersedia: <strong id="availableDayCount">{{ $availability->total_days_available }}</strong>/6 
                    (minimal 4)
                </p>
                <div class="flex gap-3">
                    @if(in_array($availability->status, ['draft', 'rejected']))
                        <button type="submit" class="px-4 py-2 text-sm bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                            Simpan Draft
                        </button>
                        <button type="button" onclick="submitAvailability()" 
                                class="px-6 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700"
                                id="submitBtn">
                            Kirim ke Waka Kurikulum
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </form>

    {{-- Print Button --}}
    @if($availability->status == 'approved')
        <div class="flex justify-end">
            <a href="{{ route('akademik.teacher-availability.print', $availability) }}" target="_blank"
               class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Cetak Surat Kesanggupan
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
function toggleDay(dayNum, isAvailable) {
    const container = document.getElementById('day-' + dayNum);
    const slotsContainer = document.getElementById('slots-' + dayNum);
    const alasanContainer = document.getElementById('alasan-' + dayNum);
    const statusEl = document.getElementById('day-status-' + dayNum);

    if (isAvailable) {
        container.classList.remove('border-red-200', 'bg-red-50');
        container.classList.add('border-green-200', 'bg-green-50');
        slotsContainer.classList.remove('hidden');
        alasanContainer.classList.add('hidden');
        statusEl.textContent = '✓ Bersedia';
        statusEl.classList.remove('text-red-600');
        statusEl.classList.add('text-green-600');
    } else {
        container.classList.remove('border-green-200', 'bg-green-50');
        container.classList.add('border-red-200', 'bg-red-50');
        slotsContainer.classList.add('hidden');
        alasanContainer.classList.remove('hidden');
        statusEl.textContent = '✗ Tidak Bersedia';
        statusEl.classList.remove('text-green-600');
        statusEl.classList.add('text-red-600');
    }

    updateDayCount();
}

function updateDayCount() {
    const checkboxes = document.querySelectorAll('input[name*="[is_available]"]');
    let count = 0;
    checkboxes.forEach(cb => { if (cb.checked) count++; });
    document.getElementById('availableDayCount').textContent = count;
    
    const submitBtn = document.getElementById('submitBtn');
    if (submitBtn) {
        submitBtn.disabled = count < 4;
        submitBtn.classList.toggle('opacity-50', count < 4);
    }
}

function submitAvailability() {
    const count = parseInt(document.getElementById('availableDayCount').textContent);
    if (count < 4) {
        alert('Minimal harus bersedia 4 hari kerja!');
        return;
    }
    if (confirm('Kirim kesanggupan mengajar ke Waka Kurikulum?')) {
        // Submit form then redirect to submit endpoint
        const form = document.getElementById('availabilityForm');
        form.submit();
        // After save, auto-submit
        setTimeout(() => {
            fetch('{{ route("akademik.teacher-availability.submit", $availability) }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            }).then(() => window.location.reload());
        }, 1000);
    }
}
</script>
@endpush
@endsection
