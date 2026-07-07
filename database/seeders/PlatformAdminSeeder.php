<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PlatformAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'platform@multigym.com'],
            [
                'name' => 'Platform Administrator',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'gym_id' => null,
            ]
        );
    }
}
