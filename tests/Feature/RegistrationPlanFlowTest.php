<?php

use App\Models\Gym;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('registration plan flow', function () {
    beforeEach(function () {
        // Seed subscription plans for testing
        SubscriptionPlan::updateOrCreate(
            ['slug' => 'professional'],
            [
                'name' => 'Professional',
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
            ]
        );
    });

    it('forces plan selection before showing the registration form', function () {
        $response = $this->get(route('platform.register'));

        $response->assertRedirect(route('platform.choose-subscription'));
    });

    it('shows the selected plan details on the registration form after redirect', function () {
        $plan = SubscriptionPlan::where('slug', 'professional')->first();

        $response = $this->get(route('platform.register', ['plan_id' => $plan->id]));

        $response->assertStatus(200);
        $response->assertSee($plan->name);
        $response->assertSee('₹' . number_format($plan->price, 0));
        $response->assertSee($plan->trial_days . ' day trial');
    });

    it('creates a subscription from the selected plan during registration', function () {
        $plan = SubscriptionPlan::where('slug', 'professional')->first();
        
        $response = $this->post(route('platform.register.store'), [
            'gym_name' => 'Peak Performance Gym',
            'owner_name' => 'Alex Owner',
            'email' => 'alex@example.com',
            'phone' => '9876543210',
            'address' => '12 Main Street',
            'city' => 'Mumbai',
            'state' => 'MH',
            'country' => 'India',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'plan_id' => $plan->id,
        ]);

        $response->assertRedirect(route('platform.onboarding.complete'));

        $gym = Gym::where('email', 'alex@example.com')->first();
        $subscription = Subscription::where('gym_id', $gym->id)->latest()->first();

        expect($subscription)->not->toBeNull()
            ->and($subscription->plan->slug)->toBe('professional')
            ->and($subscription->status)->toBe('trial')
            ->and($subscription->metadata['trial'])->toBeTrue();
    });
});
