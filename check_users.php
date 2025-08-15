<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Senior Housemaster Information:\n";
echo "==============================\n";

$senior = App\Models\User::where('role', 'senior_housemaster')->first();

if ($senior) {
    echo "Name: " . $senior->name . "\n";
    echo "Email: " . $senior->email . "\n";
    echo "House ID: " . ($senior->house_id ?? 'NULL') . "\n";
    echo "House: " . ($senior->house ? $senior->house->name : 'No house assigned') . "\n";
} else {
    echo "No senior housemaster found.\n";
}

echo "\nAll Users with house assignments:\n";
echo "================================\n";

$users = App\Models\User::with('house')->get();

foreach ($users as $user) {
    echo sprintf(
        "%-25s | %-20s | %s\n",
        $user->name,
        $user->role,
        $user->house ? $user->house->name : 'No house'
    );
}
