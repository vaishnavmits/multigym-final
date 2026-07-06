<?php

use App\Models\Gym;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

it('uses seeded demo accounts for demo login without creating users or gyms', function () {
    User::firstOrCreate(
        ['email' => 'demo-owner@example.com'],
        [
            'name' => 'Demo Owner',
            'password' => Hash::make('demo1234'),
            'role' => 'owner',
            'gym_id' => null,
        ]
    );

    $userCountBefore = User::count();
    $gymCountBefore = Gym::count();

    $response = $this->get('/platform/demo-login/owner');

    $response->assertRedirect(route('owner.dashboard'));
    $this->assertAuthenticatedAs(User::where('email', 'demo-owner@example.com')->firstOrFail());
    expect(User::count())->toBe($userCountBefore)
        ->and(Gym::count())->toBe($gymCountBefore)
        ->and(session('demo_mode'))->toBeTrue();
});

it('blocks write requests in demo mode and does not emit insert update or delete queries', function () {
    $demoUser = User::firstOrCreate(
        ['email' => 'demo-owner@example.com'],
        [
            'name' => 'Demo Owner',
            'password' => Hash::make('demo1234'),
            'role' => 'owner',
            'gym_id' => null,
        ]
    );

    $this->actingAs($demoUser);
    session(['demo_mode' => true]);

    $queries = collect();
    DB::listen(function ($query) use ($queries): void {
        $queries->push($query->sql);
    });

    $response = $this->post('/workout-plans');

    $response->assertStatus(403);

    $writeQueries = $queries->filter(fn (string $sql): bool => preg_match('/\b(INSERT|UPDATE|DELETE)\b/i', $sql) === 1);

    expect($writeQueries)->toHaveCount(0);
});
