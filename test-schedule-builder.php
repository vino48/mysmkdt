<?php

use App\Models\AcademicYear;
use App\Models\TeacherWorkloadAllocation;
use App\Models\TimeSlot;
use App\Modules\Akademik\Services\ConflictDetectionService;
use App\Modules\Akademik\Services\ScheduleBuilderService;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== SCHEDULE BUILDER BACKEND TEST ===\n\n";

// Get active academic year
$academicYear = AcademicYear::where('is_active', true)->first();
if (!$academicYear) {
    echo "❌ No active academic year found\n";
    exit(1);
}
echo "✅ Academic Year: {$academicYear->nama_tahun_ajaran}\n\n";

// Test 1: ConflictDetectionService
echo "--- Test 1: Conflict Detection Service ---\n";
$conflictService = new ConflictDetectionService();

$allocation = TeacherWorkloadAllocation::first();
if ($allocation) {
    $fulfillment = $conflictService->checkAllocationFulfillment($allocation->id);
    echo "Allocation: {$allocation->teacher->nama_lengkap} - {$allocation->subject->nama_mapel}\n";
    echo "Allocated Hours: {$fulfillment['allocated_hours']}\n";
    echo "Scheduled Hours: {$fulfillment['scheduled_hours']}\n";
    echo "Remaining Hours: {$fulfillment['remaining_hours']}\n";
    echo "Percentage: {$fulfillment['percentage']}%\n";
    echo "Fulfilled: " . ($fulfillment['fulfilled'] ? 'Yes' : 'No') . "\n";
} else {
    echo "❌ No allocation found\n";
}

echo "\n--- Test 2: Available Time Slots ---\n";
if ($allocation) {
    $availableSlots = $conflictService->getAvailableTimeSlotsForTeacher(
        $allocation->teacher_id,
        1, // Senin
        $academicYear->id
    );
    echo "Available slots for {$allocation->teacher->nama_lengkap} on Monday: {$availableSlots->count()}\n";
    
    $classAvailableSlots = $conflictService->getAvailableTimeSlotsForClass(
        $allocation->class_room_id,
        1, // Senin
        $academicYear->id
    );
    echo "Available slots for {$allocation->classRoom->nama_kelas} on Monday: {$classAvailableSlots->count()}\n";
}

echo "\n--- Test 3: Schedule Builder Service ---\n";
$builderService = new ScheduleBuilderService($conflictService);

$readyAllocations = $builderService->getReadyAllocations($academicYear->id);
echo "Ready allocations: " . count($readyAllocations) . "\n";

foreach (array_slice($readyAllocations, 0, 3) as $item) {
    $alloc = $item['allocation'];
    echo "  - {$alloc->teacher->nama_lengkap} | {$alloc->subject->nama_mapel} | {$alloc->classRoom->nama_kelas} | ";
    echo "{$item['scheduled_count']}/{$alloc->allocated_hours} jam ({$item['fulfillment']['percentage']}%)\n";
}

echo "\n--- Test 4: Schedule Statistics ---\n";
$stats = $builderService->getScheduleStatistics($academicYear->id);
echo "Total Allocations: {$stats['total_allocations']} jam\n";
echo "Total Scheduled: {$stats['total_scheduled']} jam\n";
echo "Published: {$stats['published']} jam\n";
echo "Draft: {$stats['draft']} jam\n";
echo "Remaining: {$stats['remaining']} jam\n";
echo "Progress: {$stats['percentage']}%\n";
echo "Conflicts: {$stats['conflicts']}\n";

echo "\n--- Test 5: Create Schedule Test ---\n";
if ($allocation && $availableSlots->isNotEmpty()) {
    $firstSlot = $availableSlots->first();
    
    echo "Attempting to create schedule:\n";
    echo "  Teacher: {$allocation->teacher->nama_lengkap}\n";
    echo "  Subject: {$allocation->subject->nama_mapel}\n";
    echo "  Class: {$allocation->classRoom->nama_kelas}\n";
    echo "  Time: {$firstSlot->getDayName()}, {$firstSlot->getTimeRange()}\n";
    
    $result = $builderService->createScheduleFromAllocation([
        'workload_allocation_id' => $allocation->id,
        'time_slot_id' => $firstSlot->id,
        'ruang_kelas' => 'Test Room',
    ]);
    
    if ($result['success']) {
        echo "✅ Schedule created successfully!\n";
        echo "  Schedule ID: {$result['schedule']->id}\n";
        echo "  Status: {$result['schedule']->status}\n";
        
        // Clean up - delete test schedule
        $result['schedule']->delete();
        echo "  (Test schedule deleted)\n";
    } else {
        echo "❌ Failed: {$result['message']}\n";
    }
}

echo "\n=== ALL TESTS COMPLETED ===\n";
