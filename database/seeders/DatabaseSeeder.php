<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        \App\Models\User::firstOrCreate(
            ['email' => '411231150@mahasiswa.undira.ac.id'],
            [
                'name' => 'Admin Mahasiswa',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin'
            ]
        );

        // 2. Create Sample Member
        $member = \App\Models\User::firstOrCreate(
            ['email' => 'member@smarthub.com'],
            [
                'name' => 'Budi Member',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'member'
            ]
        );

        // 3. Create Equipments
        $equipments = [
            ['name' => 'MacBook Pro M2', 'serial_number' => 'MBP-001', 'status' => 'available', 'condition' => 'good'],
            ['name' => 'MacBook Pro M2', 'serial_number' => 'MBP-002', 'status' => 'available', 'condition' => 'good'],
            ['name' => 'iPad Air 5', 'serial_number' => 'IPD-001', 'status' => 'available', 'condition' => 'good'],
            ['name' => 'Camera Sony A7IV', 'serial_number' => 'CAM-001', 'status' => 'borrowed', 'condition' => 'good'],
            ['name' => 'Tripod Libec', 'serial_number' => 'TRP-001', 'status' => 'available', 'condition' => 'maintenance'],
            ['name' => 'Wacom Intuos', 'serial_number' => 'WAC-001', 'status' => 'available', 'condition' => 'good'],
        ];

        foreach ($equipments as $eq) {
            \App\Models\Equipment::firstOrCreate(['serial_number' => $eq['serial_number']], $eq);
        }

        // 4. Create Sample Bookings
        $eq1 = \App\Models\Equipment::where('serial_number', 'MBP-001')->first();
        $eq2 = \App\Models\Equipment::where('serial_number', 'CAM-001')->first();

        \App\Models\Booking::create([
            'user_id' => $member->id,
            'equipment_id' => $eq1->id,
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(3),
            'status' => 'pending'
        ]);

        \App\Models\Booking::create([
            'user_id' => $member->id,
            'equipment_id' => $eq2->id,
            'start_date' => now()->subDays(2),
            'end_date' => now()->addDay(),
            'status' => 'approved'
        ]);
    }
}
