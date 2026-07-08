<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Gym;
use App\Models\Membership;
use App\Models\Member;
use App\Models\Trainer;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ===== DEMO GYM =====
        $demoGym = Gym::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo Gym',
                'phone' => '1234567890',
                'address' => 'Demo Street, Demo City',
            ]
        );

        // ===== PRODUCTION GYM =====
        $gym = Gym::firstOrCreate(
            ['name' => 'Gold Gym'],
            [
                'email' => 'goldgym@gmail.com',
                'phone' => '9876543210',
                'address' => 'Main Street',
            ]
        );

        // ===== MEMBERSHIP PLANS =====
        Membership::firstOrCreate(
            ['gym_id' => $demoGym->id, 'name' => 'Gold'],
            [
                'duration' => 30,
                'price' => 1000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        Membership::firstOrCreate(
            ['gym_id' => $demoGym->id, 'name' => 'Premium'],
            [
                'duration' => 60,
                'price' => 2000,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
        Membership::firstOrCreate(
            ['gym_id' => $demoGym->id, 'name' => 'Platinum'],
            [
                'duration' => 90,
                'price' => 3000,
                'created_at' => now(),
                'updated_at' => now(),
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

        // ===== PRODUCTION USERS =====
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

        // ===== DEMO USERS =====
        // 1. Platform Owner (Super Admin)
        User::firstOrCreate(
            ['email' => 'demo-platform@example.com'],
            [
                'name' => 'Demo Platform Owner',
                'password' => Hash::make('demo1234'),
                'role' => 'super_admin',
                'gym_id' => null, // Platform-level, no gym
            ]
        );

        // 2. Gym Owner
        User::firstOrCreate(
            ['email' => 'demo-owner@example.com'],
            [
                'name' => 'Demo Owner',
                'password' => Hash::make('demo1234'),
                'role' => 'owner',
                'gym_id' => $demoGym->id,
            ]
        );

        // 3. Trainer
        User::firstOrCreate(
            ['email' => 'demo-trainer@example.com'],
            [
                'name' => 'Demo Trainer',
                'password' => Hash::make('demo1234'),
                'role' => 'trainer',
                'gym_id' => $demoGym->id,
            ]
        );

        // 4. Member
        User::firstOrCreate(
            ['email' => 'demo-member@example.com'],
            [
                'name' => 'Demo Member',
                'password' => Hash::make('demo1234'),
                'role' => 'member',
                'gym_id' => $demoGym->id,
            ]
        );

        // ===== DEMO DATA (Sample Trainer & Member) =====
        // Create sample trainer for demo purposes
        $demoTrainer = Trainer::firstOrCreate(
            ['user_id' => User::where('email', 'demo-trainer@example.com')->value('id')],
            [
                'gym_id' => $demoGym->id,
                'name' => 'Demo Trainer',
                'email' => 'demo-trainer@example.com',
                'phone' => '9876543210',
                'status' => 1,
            ]
        );

        // Create sample member for demo purposes
        $demomember = Member::firstOrCreate(
            ['user_id' => User::where('email', 'demo-member@example.com')->value('id')],
            [
                'gym_id' => $demoGym->id,
                'name' => 'Demo Member',
                'email' => 'demo-member@example.com',
                'phone' => '9876543210',
                'status' => 1,
            ]
        );
    }
}