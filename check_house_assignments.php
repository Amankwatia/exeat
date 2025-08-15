<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Housemaster Users and their House Assignments:\n";
echo "==============================================\n";

// Get all housemasters and senior housemasters
$housemasters = App\Models\User::whereIn('role', ['housemaster', 'senior_housemaster'])->get();

foreach ($housemasters as $user) {
    echo "\nUser: {$user->name} ({$user->email}) - Role: {$user->role}\n";
    echo "House ID: " . ($user->house_id ?? 'NULL') . "\n";

    if ($user->house_id) {
        $house = $user->house;
        if ($house) {
            echo "House Name: {$house->name}\n";
            echo "House Housemaster ID: " . ($house->housemaster_id ?? 'NULL') . "\n";
            echo "Is this user the housemaster? " . ($house->housemaster_id == $user->id ? 'YES' : 'NO') . "\n";
        } else {
            echo "House: NOT FOUND (house_id exists but house doesn't exist)\n";
        }
    } else {
        echo "House: Not assigned\n";
    }
    echo "---\n";
}

echo "\nAll Houses and their Housemasters:\n";
echo "==================================\n";

$houses = App\Models\House::with('housemaster')->get();

foreach ($houses as $house) {
    echo "\nHouse: {$house->name} (ID: {$house->id})\n";
    echo "Housemaster ID: " . ($house->housemaster_id ?? 'NULL') . "\n";

    if ($house->housemaster_id) {
        $housemaster = $house->housemaster;
        if ($housemaster) {
            echo "Housemaster: {$housemaster->name} ({$housemaster->email})\n";
        } else {
            echo "Housemaster: NOT FOUND (housemaster_id exists but user doesn't exist)\n";
        }
    } else {
        echo "Housemaster: Not assigned\n";
    }
    echo "---\n";
}
