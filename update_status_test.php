<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ExeatRequest;

// Update some departed requests to returned status
$updated = ExeatRequest::where('status', 'departed')->limit(2)->update(['status' => 'returned']);
echo "Updated $updated exeat requests to 'returned' status\n";

// Show current status distribution
$statuses = ExeatRequest::selectRaw('status, count(*) as count')->groupBy('status')->get();
echo "\nCurrent status distribution:\n";
foreach ($statuses as $status) {
    echo "{$status->status}: {$status->count}\n";
}

// Show specific requests that should have security assessment
echo "\nExeat requests that should show Security Assessment (departed/returned):\n";
$assessmentRequests = ExeatRequest::whereIn('status', ['departed', 'returned'])
    ->with('student')
    ->get();

foreach ($assessmentRequests as $request) {
    echo "ID: {$request->id} | Student: {$request->student->name} | Status: {$request->status} | Security Status: " . ($request->security_status ?? 'None') . "\n";
}
