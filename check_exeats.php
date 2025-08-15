<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Exeat Requests Status Check:\n";
echo "============================\n";

$exeats = App\Models\ExeatRequest::with(['student', 'house'])->get();

echo "Total exeat requests: " . $exeats->count() . "\n\n";

foreach ($exeats as $exeat) {
    echo sprintf(
        "ID: %d | Student: %s | House: %s | Status: %s\n",
        $exeat->id,
        $exeat->student->name ?? 'Unknown',
        $exeat->house->name ?? 'Unknown',
        $exeat->status
    );
}

echo "\nExeats by status:\n";
echo "================\n";
$statusCounts = App\Models\ExeatRequest::select('status', \DB::raw('count(*) as count'))
    ->groupBy('status')
    ->pluck('count', 'status');

foreach ($statusCounts as $status => $count) {
    echo $status . ": " . $count . "\n";
}

// Let's also manually update some exeats to 'departed' status for testing
echo "\nUpdating some exeats to 'departed' status for testing...\n";
App\Models\ExeatRequest::where('status', 'approved')->limit(2)->update(['status' => 'departed']);

echo "Updated! New status counts:\n";
$statusCounts = App\Models\ExeatRequest::select('status', \DB::raw('count(*) as count'))
    ->groupBy('status')
    ->pluck('count', 'status');

foreach ($statusCounts as $status => $count) {
    echo $status . ": " . $count . "\n";
}
