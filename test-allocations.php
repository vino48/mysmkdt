<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Schedule Builder Allocations ===\n\n";

// Check approved/active allocations
$allocations = \App\Models\TeacherWorkloadAllocation::whereIn('status', ['approved', 'active'])->count();
echo "Total approved/active allocations: $allocations\n\n";

// Check all allocations by status
$statuses = \App\Models\TeacherWorkloadAllocation::select('status', \DB::raw('count(*) as total'))
    ->groupBy('status')
    ->get();

echo "Allocations by status:\n";
foreach ($statuses as $status) {
    echo "  - {$status->status}: {$status->total}\n";
}

echo "\n";

// Get first allocation with relations
$first = \App\Models\TeacherWorkloadAllocation::with(['teacher', 'subject', 'classRoom'])->first();
if ($first) {
    echo "Sample allocation:\n";
    echo "  ID: {$first->id}\n";
    echo "  Status: {$first->status}\n";
    echo "  Teacher: {$first->teacher->name}\n";
    echo "  Subject: {$first->subject->name}\n";
    echo "  Class: {$first->classRoom->name}\n";
    echo "  Hours per week (accessor): {$first->hours_per_week}\n";
    echo "  Allocated hours (raw): {$first->allocated_hours}\n";
}
