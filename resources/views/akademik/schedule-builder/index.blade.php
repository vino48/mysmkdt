@extends('layouts.app')

@section('title', 'Pembuat Jadwal Pelajaran')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-start">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Pembuat Jadwal Pelajaran</h2>
            <p class="text-sm text-gray-500 mt-1">Susun jadwal pelajaran dengan drag & drop</p>
        </div>
        <div class="flex gap-2">
            <button onclick="autoGenerate()" class="inline-flex items-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors">
                <span class="material-symbols-outlined text-lg">auto_awesome</span>
                Generate Otomatis
            </button>
            <button onclick="saveSchedule()" class="inline-flex items-center gap-2 px-4 py-2 bg-brand-primary text-white rounded-lg text-sm font-medium hover:bg-blue-800 transition-colors">
                <span class="material-symbols-outlined text-lg">save</span>
                Simpan Jadwal
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tahun Akademik</label>
                <select id="academicYearSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" {{ $selectedAcademicYear->id == $year->id ? 'selected' : '' }}>
                            {{ $year->tahun_ajaran }} - Semester {{ $year->semester }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                <select id="classRoomSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                    <option value="">Pilih Kelas</option>
                    @foreach($classRooms as $class)
                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button onclick="loadSchedule()" class="w-full px-4 py-2 bg-brand-primary text-white rounded-lg text-sm font-medium hover:bg-blue-800 transition-colors">
                    Muat Jadwal
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Available Allocations Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 p-5 sticky top-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                        <span class="material-symbols-outlined text-purple-600">inventory_2</span>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900">Alokasi Tersedia</h3>
                        <p class="text-xs text-gray-500">Drag ke jadwal</p>
                    </div>
                </div>

                <div id="availableAllocations" class="space-y-2 max-h-[600px] overflow-y-auto custom-scrollbar">
                    <!-- Will be populated via JavaScript -->
                    <div class="text-center py-8 text-gray-400">
                        <span class="material-symbols-outlined text-4xl">inbox</span>
                        <p class="text-xs mt-2">Pilih kelas untuk melihat alokasi</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Schedule Grid -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-5 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Jadwal Pelajaran</h3>
                            <p class="text-xs text-gray-500 mt-1" id="scheduleInfo">Pilih kelas untuk mulai menyusun jadwal</p>
                        </div>
                        <div class="flex gap-2">
                            <button onclick="clearSchedule()" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus Semua">
                                <span class="material-symbols-outlined">delete_sweep</span>
                            </button>
                            <button onclick="printSchedule()" class="p-2 text-gray-600 hover:bg-gray-50 rounded-lg transition-colors" title="Cetak">
                                <span class="material-symbols-outlined">print</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse" id="scheduleTable">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase border-r border-gray-200 w-24">Jam</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase border-r border-gray-200">Senin</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase border-r border-gray-200">Selasa</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase border-r border-gray-200">Rabu</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase border-r border-gray-200">Kamis</th>
                                <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase">Jumat</th>
                            </tr>
                        </thead>
                        <tbody id="scheduleBody">
                            @foreach($timeSlots as $slot)
                            <tr class="border-t border-gray-200">
                                <td class="px-4 py-3 text-xs font-medium text-gray-700 border-r border-gray-200 bg-gray-50">
                                    <div class="text-center">
                                        <div class="font-semibold">{{ $slot->order }}</div>
                                        <div class="text-gray-500">{{ substr($slot->start_time, 0, 5) }}</div>
                                        <div class="text-gray-400 text-[10px]">{{ substr($slot->end_time, 0, 5) }}</div>
                                    </div>
                                </td>
                                @foreach(['monday', 'tuesday', 'wednesday', 'thursday', 'friday'] as $day)
                                <td class="px-2 py-2 border-r border-gray-200 align-top {{ $day === 'friday' ? '' : '' }}">
                                    <div class="schedule-cell min-h-[80px] p-2 rounded-lg border-2 border-dashed border-gray-200 hover:border-brand-primary hover:bg-blue-50 transition-all"
                                         data-day="{{ $day }}"
                                         data-slot="{{ $slot->id }}"
                                         ondrop="drop(event)"
                                         ondragover="allowDrop(event)"
                                         ondragleave="dragLeave(event)">
                                        <!-- Schedule items will be placed here -->
                                    </div>
                                </td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Legend -->
            <div class="mt-4 bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-center gap-6 text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-blue-100 border border-blue-300 rounded"></div>
                        <span class="text-gray-600">Mata Pelajaran</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-green-100 border border-green-300 rounded"></div>
                        <span class="text-gray-600">Istirahat</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-yellow-100 border border-yellow-300 rounded"></div>
                        <span class="text-gray-600">Konflik Terdeteksi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let currentClassRoomId = null;
let allocations = [];
let scheduleData = {};

// Load available allocations
async function loadAllocations() {
    const classRoomId = document.getElementById('classRoomSelect').value;
    const academicYearId = document.getElementById('academicYearSelect').value;
    
    if (!classRoomId) return;
    
    currentClassRoomId = classRoomId;
    
    try {
        const response = await fetch(`/akademik/schedule-builder/allocations?class_room_id=${classRoomId}&academic_year_id=${academicYearId}`);
        const data = await response.json();
        
        allocations = data.allocations;
        renderAllocations();
    } catch (error) {
        console.error('Error loading allocations:', error);
    }
}

function renderAllocations() {
    const container = document.getElementById('availableAllocations');
    
    if (allocations.length === 0) {
        container.innerHTML = `
            <div class="text-center py-8 text-gray-400">
                <span class="material-symbols-outlined text-4xl">inbox</span>
                <p class="text-xs mt-2">Tidak ada alokasi tersedia</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = allocations.map(allocation => `
        <div class="allocation-item p-3 bg-blue-50 border border-blue-200 rounded-lg cursor-move hover:shadow-md transition-shadow"
             draggable="true"
             ondragstart="drag(event)"
             data-allocation-id="${allocation.id}"
             data-subject="${allocation.subject.name}"
             data-teacher="${allocation.teacher.name}"
             data-hours="${allocation.hours_per_week}">
            <div class="flex items-start gap-2">
                <span class="material-symbols-outlined text-brand-primary text-lg">book</span>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-gray-900 truncate">${allocation.subject.name}</p>
                    <p class="text-[10px] text-gray-600 truncate">${allocation.teacher.name}</p>
                    <div class="flex items-center gap-1 mt-1">
                        <span class="text-[10px] px-2 py-0.5 bg-blue-100 text-blue-700 rounded-full">${allocation.hours_per_week} jam</span>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

// Drag and Drop Functions
function drag(event) {
    const allocationId = event.target.dataset.allocationId;
    const subject = event.target.dataset.subject;
    const teacher = event.target.dataset.teacher;
    
    event.dataTransfer.setData('allocationId', allocationId);
    event.dataTransfer.setData('subject', subject);
    event.dataTransfer.setData('teacher', teacher);
    event.target.style.opacity = '0.5';
}

function allowDrop(event) {
    event.preventDefault();
    event.currentTarget.classList.add('border-brand-primary', 'bg-blue-50');
}

function dragLeave(event) {
    event.currentTarget.classList.remove('border-brand-primary', 'bg-blue-50');
}

function drop(event) {
    event.preventDefault();
    const cell = event.currentTarget;
    cell.classList.remove('border-brand-primary', 'bg-blue-50');
    
    const allocationId = event.dataTransfer.getData('allocationId');
    const subject = event.dataTransfer.getData('subject');
    const teacher = event.dataTransfer.getData('teacher');
    const day = cell.dataset.day;
    const slotId = cell.dataset.slot;
    
    // Check if cell already has content
    if (cell.querySelector('.schedule-item')) {
        alert('Slot ini sudah terisi. Hapus terlebih dahulu.');
        return;
    }
    
    // Add schedule item
    const scheduleItem = document.createElement('div');
    scheduleItem.className = 'schedule-item p-2 bg-blue-100 border border-blue-300 rounded-lg relative group';
    scheduleItem.innerHTML = `
        <button onclick="removeScheduleItem(this)" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-xs">
            ×
        </button>
        <p class="text-xs font-semibold text-gray-900 truncate">${subject}</p>
        <p class="text-[10px] text-gray-600 truncate">${teacher}</p>
    `;
    
    cell.appendChild(scheduleItem);
    
    // Store in schedule data
    if (!scheduleData[day]) scheduleData[day] = {};
    scheduleData[day][slotId] = { allocationId, subject, teacher };
    
    // Reset drag source opacity
    document.querySelectorAll('.allocation-item').forEach(item => {
        item.style.opacity = '1';
    });
}

function removeScheduleItem(button) {
    const cell = button.closest('.schedule-cell');
    const day = cell.dataset.day;
    const slotId = cell.dataset.slot;
    
    button.parentElement.remove();
    
    if (scheduleData[day]) {
        delete scheduleData[day][slotId];
    }
}

function clearSchedule() {
    if (!confirm('Yakin ingin menghapus semua jadwal?')) return;
    
    document.querySelectorAll('.schedule-item').forEach(item => item.remove());
    scheduleData = {};
}

async function saveSchedule() {
    if (!currentClassRoomId) {
        alert('Pilih kelas terlebih dahulu');
        return;
    }
    
    if (Object.keys(scheduleData).length === 0) {
        alert('Jadwal masih kosong');
        return;
    }
    
    try {
        const response = await fetch('/akademik/schedule-builder/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                class_room_id: currentClassRoomId,
                academic_year_id: document.getElementById('academicYearSelect').value,
                schedule: scheduleData
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Jadwal berhasil disimpan!');
        } else {
            alert('Gagal menyimpan jadwal: ' + result.message);
        }
    } catch (error) {
        console.error('Error saving schedule:', error);
        alert('Terjadi kesalahan saat menyimpan jadwal');
    }
}

async function loadSchedule() {
    await loadAllocations();
    
    const classRoom = document.getElementById('classRoomSelect');
    const selectedOption = classRoom.options[classRoom.selectedIndex];
    document.getElementById('scheduleInfo').textContent = `Jadwal untuk ${selectedOption.text}`;
}

async function autoGenerate() {
    if (!currentClassRoomId) {
        alert('Pilih kelas terlebih dahulu');
        return;
    }
    
    if (!confirm('Generate jadwal otomatis? Jadwal yang ada akan ditimpa.')) return;
    
    try {
        const response = await fetch('/akademik/schedule-builder/auto-generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                class_room_id: currentClassRoomId,
                academic_year_id: document.getElementById('academicYearSelect').value
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Jadwal berhasil di-generate!');
            loadSchedule();
        } else {
            alert('Gagal generate jadwal: ' + result.message);
        }
    } catch (error) {
        console.error('Error auto-generating schedule:', error);
        alert('Terjadi kesalahan saat generate jadwal');
    }
}

function printSchedule() {
    window.print();
}

// Initialize
document.getElementById('classRoomSelect')?.addEventListener('change', loadSchedule);
document.getElementById('academicYearSelect')?.addEventListener('change', loadSchedule);
</script>

<style>
@media print {
    .no-print { display: none !important; }
}
</style>
@endpush
@endsection
