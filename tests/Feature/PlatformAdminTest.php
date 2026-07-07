<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('super admin can sign in to the platform dashboard', function () {
    $user = User::create([
        'name' => 'Platform Admin',
        'email' => 'platform@multigym.com',
        'password' => Hash::make('password123'),
        'role' => 'super_admin',
        'gym_id' => null,
    ]);

    $response = $this->post('/platform/login', [
        'email' => $user->email,
        'password' => 'password123',
    ]);

    $response->assertRedirect('/platform/dashboard');
    $this->assertAuthenticatedAs($user);
});

test('non platform admins cannot access the platform dashboard', function () {
    $user = User::create([
        'name' => 'Gym Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('password123'),
        'role' => 'admin',
        'gym_id' => 1,
    ]);

    $response = $this->actingAs($user)->get('/platform/dashboard');

    $response->assertStatus(403);
});
