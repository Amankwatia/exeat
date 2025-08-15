<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ExeatRequest;
use App\Models\User;

// Get the security officer
$securityOfficer = User::where('role', 'security')->first();

if (!$securityOfficer) {
    echo "No security officer found!\n";
    exit(1);
}

// Add some security assessments to the departed/returned exeat requests
$requests = ExeatRequest::whereIn('status', ['departed', 'returned'])->get();

echo "Adding security assessments to " . $requests->count() . " exeat requests...\n\n";

foreach ($requests as $request) {
    // Randomly assign ontime or overstay for demonstration
    $status = rand(0, 1) ? 'ontime' : 'overstay';
    $remarks = $status === 'ontime'
        ? 'Student returned on time as expected.'
        : 'Student returned late. Follow-up required.';

    $request->update([
        'security_status' => $status,
        'security_remarks' => $remarks,
        'security_officer_id' => $securityOfficer->id,
        'security_updated_at' => now(),
    ]);

    echo "ID: {$request->id} | Student: {$request->student->name} | Status: {$status}\n";
}

echo "\nSecurity assessments added successfully!\n";
