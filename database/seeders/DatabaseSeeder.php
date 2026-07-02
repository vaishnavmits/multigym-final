<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Gym;
use App\Models\Membership;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // =========================
        // 1. CREATE GYM
        // =========================
   $gym = Gym::create([
    'name' => 'Gold Gym',
    'email' => 'goldgym@gmail.com',
    'phone' => '9876543210',
    'address' => 'Main Street'
]);
        // =========================
        // 2. MEMBERSHIP PLANS
        // =========================
Membership::insert([
    [
        'gym_id' => $gym->id,
        'name' => 'Gold',
        'duration' => 30,
        'price' => 1000,
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'gym_id' => $gym->id,
        'name' => 'Premium',
        'duration' => 60,
        'price' => 2000,
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'gym_id' => $gym->id,
        'name' => 'Platinum',
        'duration' => 90,
        'price' => 3000,
        'created_at' => now(),
        'updated_at' => now()
    ],
]);
        // =========================
        // 3. ADMIN USER
        // =========================
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gym.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'gym_id' => $gym->id
        ]);

        // =========================
        // 4. TRAINER USER
        // =========================
        User::create([
            'name' => 'Trainer Rahul',
            'email' => 'trainer@goldgym.com',
            'password' => Hash::make('password123'),
            'role' => 'trainer',
            'gym_id' => $gym->id
        ]);

        // =========================
        // 5. OWNER USER
        // =========================
        User::create([
            'name' => 'Owner',
            'email' => 'owner@gym.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'gym_id' => $gym->id
        ]);
    }
}