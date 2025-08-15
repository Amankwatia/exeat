<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    // Test creating a head user
    $user = App\Models\User::create([
        'name' => 'Test Head User',
        'email' => 'testhead@example.com',
        'role' => 'head',
        'password' => password_hash('password123', PASSWORD_DEFAULT)
    ]);
    echo "Successfully created head user with ID: {$user->id}\n";

    // Test creating an assistant head user
    $user2 = App\Models\User::create([
        'name' => 'Test Assistant Head',
        'email' => 'assistanthead@example.com',
        'role' => 'assistant_head',
        'password' => password_hash('password123', PASSWORD_DEFAULT)
    ]);
    echo "Successfully created assistant_head user with ID: {$user2->id}\n";

    // Test creating a senior housemaster
    $user3 = App\Models\User::create([
        'name' => 'Test Senior Housemaster',
        'email' => 'seniorhm@example.com',
        'role' => 'senior_housemaster',
        'house_id' => 1, // Assuming house with ID 1 exists
        'password' => password_hash('password123', PASSWORD_DEFAULT)
    ]);
    echo "Successfully created senior_housemaster user with ID: {$user3->id}\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
