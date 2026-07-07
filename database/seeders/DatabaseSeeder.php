<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Gym;
use App\Models\Membership;
use Database\Seeders\PlatformAdminSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $gym = Gym::firstOrCreate(
            ['name' => 'Gold Gym'],
            [
                'email' => 'goldgym@gmail.com',
                'phone' => '9876543210',
                'address' => 'Main Street',
            ]
        );

        Membership::firstOrCreate(
            ['gym_id' => $gym->id, 'name' => 'Gold'],
            [
                'duration' => 30,
                'price' => 1000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        Membership::firstOrCreate(
            ['gym_id' => $gym->id, 'name' => 'Premium'],
            [
                'duration' => 60,
                'price' => 2000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        Membership::firstOrCreate(
            ['gym_id' => $gym->id, 'name' => 'Platinum'],
            [
                'duration' => 90,
                'price' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@gym.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'gym_id' => $gym->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'trainer@goldgym.com'],
            [
                'name' => 'Trainer Rahul',
                'password' => Hash::make('password123'),
                'role' => 'trainer',
                'gym_id' => $gym->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'owner@gym.com'],
            [
                'name' => 'Owner',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'gym_id' => $gym->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'demo-owner@example.com'],
            [
                'name' => 'Demo Owner',
                'password' => Hash::make('demo1234'),
                'role' => 'owner',
                'gym_id' => $gym->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'demo-trainer@example.com'],
            [
                'name' => 'Demo Trainer',
                'password' => Hash::make('demo1234'),
                'role' => 'trainer',
                'gym_id' => $gym->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'demo-member@example.com'],
            [
                'name' => 'Demo Member',
                'password' => Hash::make('demo1234'),
                'role' => 'member',
                'gym_id' => $gym->id,
            ]
        );

        $this->call(PlatformAdminSeeder::class);
    }
}