<?php

use App\Models\Gym;
use App\Models\Subscription;
use App\Models\User;
use App\Platform\Actions\AssignTrialSubscriptionAction;
use App\Platform\Actions\CreateGymAction;
use App\Platform\Actions\CreateOwnerAction;
use App\Platform\Actions\InitializeGymAction;
use App\Platform\Actions\LoginOwnerAction;
use App\Platform\Services\OnboardingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

it('redirects new registrations to subscription selection and creates an initial subscription', function () {
    $response = $this->post('/platform/register-gym', [
        'gym_name' => 'Northstar Fitness',
        'owner_name' => 'Ava Carter',
        'email' => 'ava@example.com',
        'phone' => '555-0100',
        'address' => '10 Market Street',
        'city' => 'Seattle',
        'state' => 'WA',
        'country' => 'USA',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('platform.choose-subscription'));
    $this->assertAuthenticated();

    $owner = User::where('email', 'ava@example.com')->firstOrFail();
    $gym = Gym::findOrFail($owner->gym_id);

    $subscription = Subscription::where('gym_id', $gym->id)->latest()->first();
    expect($subscription)->not->toBeNull();
    expect($subscription->status)->toBe('active');
});

it('rejects duplicate onboarding emails with a clear validation message', function () {
    User::factory()->create([
        'name' => 'Existing Owner',
        'email' => 'bodyfit@gmail.com',
        'role' => 'owner',
    ]);

    $response = $this->post('/platform/register', [
        'gym_name' => 'BodyFit',
        'owner_name' => 'BodyFit Owner',
        'email' => 'bodyfit@gmail.com',
        'phone' => '555-0100',
        'address' => '10 Market Street',
        'city' => 'Seattle',
        'state' => 'WA',
        'country' => 'USA',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors(['email' => 'This email is already registered.']);
    expect(Gym::count())->toBe(0);
});

it('rolls back the entire onboarding transaction when a later step fails', function () {
    $service = new OnboardingService(
        new CreateGymAction(),
        new CreateOwnerAction(),
        new class extends InitializeGymAction {
            public function handle(Gym $gym): void
            {
                throw new \RuntimeException('Intentional onboarding failure');
            }
        },
        new AssignTrialSubscriptionAction(),
        app(LoginOwnerAction::class),
    );

    $thrown = null;

    try {
        $service->register([
            'gym_name' => 'Rollback Fitness',
            'owner_name' => 'Rollback Owner',
            'email' => 'rollback@example.com',
            'phone' => '555-0300',
            'address' => '22 Market Street',
            'city' => 'Austin',
            'state' => 'TX',
            'country' => 'USA',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ], Request::create('/platform/register', 'POST'));
    } catch (\RuntimeException $exception) {
        $thrown = $exception;
    }

    expect($thrown)->not->toBeNull();
    expect(User::where('email', 'rollback@example.com')->exists())->toBeFalse();
    expect(Gym::where('email', 'rollback@example.com')->exists())->toBeFalse();
});

it('persists the selected subscription plan for the authenticated owner', function () {
    $gym = Gym::create([
        'uuid' => 'demo-gym-uuid',
        'name' => 'Demo Gym',
        'email' => 'demo@example.com',
        'phone' => '555-0200',
        'address' => '1 Demo Avenue',
        'status' => true,
    ]);

    $owner = User::factory()->create([
        'name' => 'Demo Owner',
        'email' => 'demo-owner@example.com',
        'role' => 'owner',
        'gym_id' => $gym->id,
    ]);

    Auth::login($owner);

    $response = $this->post('/platform/choose-subscription', [
        'plan' => 'professional',
    ]);

    $response->assertRedirect(route('platform.onboarding.complete'));

    $subscription = Subscription::where('gym_id', $gym->id)->latest()->first();
    expect($subscription)->not->toBeNull();
    expect($subscription->metadata['plan'] ?? null)->toBe('professional');
});
