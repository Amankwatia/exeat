<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\House;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Administrator
        $admin = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@school.com',
            'password' => bcrypt('password'),
            'role' => 'administrator',
        ]);

        // Create Security Officer
        $security = User::factory()->create([
            'name' => 'Security Officer',
            'email' => 'security@school.com',
            'password' => bcrypt('password'),
            'role' => 'security',
        ]);

        // Create Head
        $head = User::factory()->create([
            'name' => 'School Head',
            'email' => 'head@school.com',
            'password' => bcrypt('password'),
            'role' => 'head',
        ]);

        // Create Assistant Head
        $assistantHead = User::factory()->create([
            'name' => 'Assistant Head',
            'email' => 'assistant.head@school.com',
            'password' => bcrypt('password'),
            'role' => 'assistant_head',
        ]);

        // Create Senior Housemaster
        $seniorHousemaster = User::factory()->create([
            'name' => 'Senior Housemaster',
            'email' => 'senior.housemaster@school.com',
            'password' => bcrypt('password'),
            'role' => 'senior_housemaster',
        ]);

        // Create Houses and Housemasters
        $houses = [
            ['name' => 'Red House', 'capacity' => 50],
            ['name' => 'Blue House', 'capacity' => 45],
            ['name' => 'Green House', 'capacity' => 48],
            ['name' => 'Yellow House', 'capacity' => 52],
        ];

        foreach ($houses as $index => $houseData) {
            // Create housemaster for each house
            $housemaster = User::factory()->create([
                'name' => $houseData['name'] . ' Housemaster',
                'email' => strtolower(str_replace(' ', '', $houseData['name'])) . '.housemaster@school.com',
                'password' => bcrypt('password'),
                'role' => 'housemaster',
            ]);

            // Create the house
            $house = House::create([
                'name' => $houseData['name'],
                'description' => 'Description for ' . $houseData['name'],
                'capacity' => $houseData['capacity'],
                'housemaster_id' => $housemaster->id,
            ]);

            // Assign the housemaster to their house
            $housemaster->house_id = $house->id;
            $housemaster->save();

            // Create some students for each house
            $students = [];
            for ($i = 1; $i <= 5; $i++) {
                $student = User::factory()->create([
                    'name' => $houseData['name'] . ' Student ' . $i,
                    'email' => strtolower(str_replace(' ', '', $houseData['name'])) . '.student' . $i . '@school.com',
                    'password' => bcrypt('password'),
                    'role' => 'student',
                    'house_id' => $house->id,
                ]);
                $students[] = $student;
            }

            // Create some sample exeat requests for each house
            foreach ($students as $student) {
                \App\Models\ExeatRequest::create([
                    'student_id' => $student->id,
                    'house_id' => $house->id,
                    'reason' => 'Family visit for ' . $student->name,
                    'destination' => 'Home - ' . $houseData['name'] . ' Area',
                    'guardian_name' => $student->name . ' Parent',
                    'guardian_phone' => '+1234567890',
                    'guardian_email' => strtolower(str_replace(' ', '', $student->name)) . '.parent@email.com',
                    'departure_date' => now()->addDays(rand(1, 7)),
                    'return_date' => now()->addDays(rand(8, 14)),
                    'status' => collect(['pending', 'approved', 'rejected'])->random(),
                    'approved_by' => rand(0, 1) ? $housemaster->id : null,
                ]);
            }
        }
    }
}
