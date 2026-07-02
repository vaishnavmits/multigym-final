<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Gym;
use App\Models\Membership;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Gym
        $gym = Gym::create([
            'name' => 'Gold Gym',
            'address' => 'Main Street'
        ]);

        // 2. Create Membership Plans
        Membership::insert([
            [
                'name' => 'Gold',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Premium',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Platinum',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // 3. Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gym.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'gym_id' => $gym->id
        ]);

        // 4. Trainer User
        User::create([
            'name' => 'Trainer Rahul',
            'email' => 'trainer@goldgym.com',
            'password' => Hash::make('password123'),
            'role' => 'trainer',
            'gym_id' => $gym->id
        ]);

        // 5. Owner User
        User::create([
            'name' => 'Owner',
            'email' => 'owner@gym.com',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'gym_id' => $gym->id
        ]);
    }
}