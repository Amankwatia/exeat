<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ExeatRequest;
use App\Models\User;

echo "Creating varied test data for security assessment filtering...\n\n";

// Get the security officer
$securityOfficer = User::where('role', 'security')->first();

if (!$securityOfficer) {
    echo "No security officer found!\n";
    exit(1);
}

// Clear existing security assessments first
ExeatRequest::query()->update([
    'security_status' => null,
    'security_remarks' => null,
    'security_officer_id' => null,
    'security_updated_at' => null,
]);

// Set up varied test scenarios
$scenarios = [
    // Some departed with no assessment yet (Pending Assessment)
    ['status' => 'departed', 'count' => 2, 'security' => null],
    // Some returned with no assessment yet (Pending Assessment)
    ['status' => 'returned', 'count' => 2, 'security' => null],
    // Some returned with ontime assessment
    ['status' => 'returned', 'count' => 3, 'security' => 'ontime'],
    // Some returned with overstay assessment
    ['status' => 'returned', 'count' => 2, 'security' => 'overstay'],
    // Some departed with ontime assessment
    ['status' => 'departed', 'count' => 1, 'security' => 'ontime'],
];

$requestIndex = 1;
foreach ($scenarios as $scenario) {
    $requests = ExeatRequest::where('status', '!=', $scenario['status'])
        ->limit($scenario['count'])
        ->get();

    foreach ($requests as $request) {
        // Update status
        $request->update(['status' => $scenario['status']]);

        // Add security assessment if specified
        if ($scenario['security']) {
            $remarks = $scenario['security'] === 'ontime'
                ? 'Student returned on time as expected.'
                : 'Student returned late. Follow-up required.';

            $request->update([
                'security_status' => $scenario['security'],
                'security_remarks' => $remarks,
                'security_officer_id' => $securityOfficer->id,
                'security_updated_at' => now(),
            ]);
        }

        echo "ID: {$request->id} | Status: {$scenario['status']} | Security: " . ($scenario['security'] ?? 'None') . "\n";

        if (++$requestIndex > 10)
            break 2; // Limit total changes
    }
}

// Show final distribution
echo "\nFinal distribution:\n";
$statuses = ExeatRequest::selectRaw('status, count(*) as count')->groupBy('status')->get();
foreach ($statuses as $status) {
    echo "Status {$status->status}: {$status->count}\n";
}

$securityCounts = [
    'ontime' => ExeatRequest::where('security_status', 'ontime')->count(),
    'overstay' => ExeatRequest::where('security_status', 'overstay')->count(),
    'pending' => ExeatRequest::whereIn('status', ['departed', 'returned'])->whereNull('security_status')->count(),
    'na' => ExeatRequest::whereNotIn('status', ['departed', 'returned'])->count(),
];

echo "\nSecurity Assessment Distribution:\n";
echo "On Time: {$securityCounts['ontime']}\n";
echo "Overstay: {$securityCounts['overstay']}\n";
echo "Pending Assessment: {$securityCounts['pending']}\n";
echo "N/A: {$securityCounts['na']}\n";

echo "\nTest data setup complete!\n";
