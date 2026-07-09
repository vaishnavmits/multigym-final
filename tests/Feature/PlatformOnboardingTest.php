<?php

use App\Models\Gym;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Platform\Actions\AssignPlanSubscriptionAction;
use App\Platform\Actions\CreateGymAction;
use App\Platform\Actions\CreateOwnerAction;
use App\Platform\Actions\InitializeGymAction;
use App\Platform\Actions\LoginOwnerAction;
use App\Platform\Services\OnboardingService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

it('redirects new registrations to onboarding complete after creating subscription', function () {
    $plan = SubscriptionPlan::create([
        'name' => 'Starter',
        'slug' => 'starter-test-' . rand(1000, 9999),
        'price' => 999.00,
        'billing_interval' => 30,
        'interval_unit' => 'days',
        'member_limit' => 100,
        'trainer_limit' => 5,
        'branch_limit' => 1,
        'trial_days' => 14,
        'features' => ['member_management', 'trainer_management', 'attendance', 'email_notifications'],
        'is_active' => true,
    ]);

    $response = $this->post(route('platform.register.store'), [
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
        'plan_id' => $plan->id,
    ]);

    $response->assertRedirect(route('platform.onboarding.complete'));

    $owner = User::where('email', 'ava@example.com')->firstOrFail();
    $gym = Gym::findOrFail($owner->gym_id);

    $subscription = Subscription::where('gym_id', $gym->id)->latest()->first();
    expect($subscription)->not->toBeNull();
    expect($subscription->status)->toBe('trial');
});


it('rejects duplicate onboarding emails with a clear validation message', function () {
    $plan = SubscriptionPlan::create([
        'name' => 'Starter',
        'slug' => 'starter-test-' . rand(1000, 9999),
        'price' => 999.00,
        'billing_interval' => 30,
        'interval_unit' => 'days',
        'member_limit' => 100,
        'trainer_limit' => 5,
        'branch_limit' => 1,
        'trial_days' => 14,
        'features' => ['member_management', 'trainer_management', 'attendance', 'email_notifications'],
        'is_active' => true,
    ]);

    User::factory()->create([
        'name' => 'Existing Owner',
        'email' => 'bodyfit@gmail.com',
        'role' => 'owner',
    ]);

    $response = $this->post(route('platform.register.store'), [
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
        'plan_id' => $plan->id,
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
        new AssignPlanSubscriptionAction(),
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
        ], Request::create('/register', 'POST'));
    } catch (\RuntimeException $exception) {
        $thrown = $exception;
    }

    expect($thrown)->not->toBeNull();
    expect(User::where('email', 'rollback@example.com')->exists())->toBeFalse();
    expect(Gym::where('email', 'rollback@example.com')->exists())->toBeFalse();
});

it('persists the selected subscription plan during registration', function () {
    // Create a subscription plan for testing
    $plan = SubscriptionPlan::create([
        'name' => 'Professional',
        'slug' => 'professional-test-' . rand(1000, 9999),
        'price' => 2499.00,
        'billing_interval' => 30,
        'interval_unit' => 'days',
        'member_limit' => 500,
        'trainer_limit' => 20,
        'branch_limit' => 3,
        'trial_days' => 14,
        'description' => 'Reports, analytics, email notifications and activity logs.',
        'features' => ['member_management', 'attendance', 'basic_payments', 'reports', 'analytics'],
        'is_active' => true,
    ]);

    $response = $this->post(route('platform.register.store'), [
        'gym_name' => 'Plan Test Gym',
        'owner_name' => 'Plan Test Owner',
        'email' => 'plantest@example.com',
        'phone' => '555-0200',
        'address' => '1 Plan Avenue',
        'city' => 'Austin',
        'state' => 'TX',
        'country' => 'USA',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'plan_id' => $plan->id,
    ]);

    $response->assertRedirect(route('platform.onboarding.complete'));

    $gym = Gym::where('email', 'plantest@example.com')->first();
    expect($gym)->not->toBeNull();

    $subscription = Subscription::where('gym_id', $gym->id)->latest()->first();
    expect($subscription)->not->toBeNull();
    expect($subscription->plan_id)->toBe($plan->id);
    expect($subscription->metadata['plan'])->toBe($plan->slug);
});

