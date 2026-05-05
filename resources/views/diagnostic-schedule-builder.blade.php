@extends('layouts.app')

@section('title', 'Schedule Builder Diagnostic')

@section('content')
<div class="p-6 max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">🔍 Schedule Builder Diagnostic Tool</h1>
    
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">1. Test Allocations Endpoint</h2>
        <div class="flex gap-4 mb-4">
            <select id="testClassId" class="px-3 py-2 border border-gray-300 rounded-lg">
                @foreach($classRooms as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
            <select id="testYearId" class="px-3 py-2 border border-gray-300 rounded-lg">
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}">{{ $year->tahun_ajaran }} - Semester {{ $year->semester }}</option>
                @endforeach
            </select>
            <button onclick="testAllocations()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Test GET Allocations
            </button>
        </div>
        <div id="allocationsResult" class="bg-gray-50 p-4 rounded-lg"></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">2. Test Save Endpoint</h2>
        <button onclick="testSave()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
            Test POST Save
        </button>
        <div id="saveResult" class="bg-gray-50 p-4 rounded-lg mt-4"></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">3. Check CSRF Token</h2>
        <div id="csrfResult" class="bg-gray-50 p-4 rounded-lg"></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">4. Database Check</h2>
        <div class="bg-gray-50 p-4 rounded-lg">
            <p><strong>Total Allocations:</strong> {{ $totalAllocations }}</p>
            <p><strong>Approved/Active:</strong> {{ $approvedAllocations }}</p>
            <p><strong>By Status:</strong></p>
            <ul class="ml-4">
                @foreach($allocationsByStatus as $status)
                    <li>{{ $status->status }}: {{ $status->total }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-xl font-semibold mb-4">5. Routes Check</h2>
        <div class="bg-gray-50 p-4 rounded-lg">
            <p><strong>Allocations Route:</strong> {{ route('akademik.schedule-builder.allocations') }}</p>
            <p><strong>Save Route:</strong> {{ route('akademik.schedule-builder.save') }}</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Check CSRF token
const csrfToken = document.querySelector('meta[name="csrf-token"]');
document.getElementById('csrfResult').innerHTML = csrfToken 
    ? `<span class="text-green-600">✓ CSRF Token found: ${csrfToken.content.substring(0, 20)}...</span>`
    : `<span class="text-red-600">✗ CSRF Token NOT found!</span>`;

async function testAllocations() {
    const result = document.getElementById('allocationsResult');
    const classId = document.getElementById('testClassId').value;
    const yearId = document.getElementById('testYearId').value;
    
    result.innerHTML = '<p class="text-gray-500">Loading...</p>';
    
    try {
        const response = await fetch(`/akademik/schedule-builder/allocations?class_room_id=${classId}&academic_year_id=${yearId}`);
        const data = await response.json();
        
        result.innerHTML = `
            <p class="text-green-600 font-semibold">✓ Status: ${response.status}</p>
            <p><strong>Success:</strong> ${data.success}</p>
            <p><strong>Allocations count:</strong> ${data.allocations ? data.allocations.length : 0}</p>
            <pre class="mt-2 text-xs overflow-x-auto">${JSON.stringify(data, null, 2)}</pre>
        `;
    } catch (error) {
        result.innerHTML = `<p class="text-red-600">✗ Error: ${error.message}</p>`;
    }
}

async function testSave() {
    const result = document.getElementById('saveResult');
    const classId = document.getElementById('testClassId').value;
    const yearId = document.getElementById('testYearId').value;
    
    result.innerHTML = '<p class="text-gray-500">Loading...</p>';
    
    const testData = {
        class_room_id: parseInt(classId),
        academic_year_id: parseInt(yearId),
        schedule: {
            monday: {
                1: { allocationId: 1, subject: 'Test', teacher: 'Test' }
            }
        }
    };
    
    try {
        const response = await fetch('/akademik/schedule-builder/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken ? csrfToken.content : ''
            },
            body: JSON.stringify(testData)
        });
        
        const data = await response.json();
        
        result.innerHTML = `
            <p class="${response.ok ? 'text-green-600' : 'text-red-600'} font-semibold">Status: ${response.status}</p>
            <pre class="mt-2 text-xs overflow-x-auto">${JSON.stringify(data, null, 2)}</pre>
        `;
    } catch (error) {
        result.innerHTML = `<p class="text-red-600">✗ Error: ${error.message}</p>`;
    }
}
</script>
@endpush
@endsection
