<?php

use App\Models\Gym;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('subscription access control', function () {
    it('blocks premium features for starter plans', function () {
        $gym = Gym::create(['name' => 'Starter Gym', 'email' => 'starter@example.com', 'phone' => '123', 'address' => 'Test', 'status' => 1]);
        $plan = SubscriptionPlan::create([
            'name' => 'Starter',
            'slug' => 'starter',
            'price' => 999,
            'billing_interval' => 30,
            'interval_unit' => 'days',
            'member_limit' => 100,
            'trainer_limit' => 5,
            'branch_limit' => 1,
            'trial_days' => 14,
            'features' => ['member_management', 'attendance', 'basic_payments'],
            'is_active' => true,
        ]);
        Subscription::create([
            'gym_id' => $gym->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'metadata' => ['trial' => false],
        ]);
        $owner = User::factory()->create([
            'role' => 'owner',
            'gym_id' => $gym->id,
        ]);

        $this->actingAs($owner);

        $this->get('/reports')->assertForbidden();
    });

    it('redirects expired subscriptions to the renewal page', function () {
        $gym = Gym::create(['name' => 'Expired Gym', 'email' => 'expired@example.com', 'phone' => '123', 'address' => 'Test', 'status' => 1]);
        $plan = SubscriptionPlan::create([
            'name' => 'Professional',
            'slug' => 'professional',
            'price' => 2499,
            'billing_interval' => 30,
            'interval_unit' => 'days',
            'member_limit' => 500,
            'trainer_limit' => 20,
            'branch_limit' => 3,
            'trial_days' => 14,
            'features' => ['member_management', 'attendance', 'basic_payments', 'reports', 'analytics'],
            'is_active' => true,
        ]);
        Subscription::create([
            'gym_id' => $gym->id,
            'plan_id' => $plan->id,
            'status' => 'expired',
            'starts_at' => now()->subMonths(2),
            'ends_at' => now()->subDay(),
            'metadata' => ['trial' => false],
        ]);
        $owner = User::factory()->create([
            'role' => 'owner',
            'gym_id' => $gym->id,
        ]);

        $this->actingAs($owner);

        $this->get('/dashboard')->assertRedirect('/subscription/expired');
    });

    it('allows enterprise features when the plan supports them', function () {
        $gym = Gym::create(['name' => 'Enterprise Gym', 'email' => 'enterprise@example.com', 'phone' => '123', 'address' => 'Test', 'status' => 1]);
        $plan = SubscriptionPlan::create([
            'name' => 'Enterprise',
            'slug' => 'enterprise',
            'price' => 4999,
            'billing_interval' => 30,
            'interval_unit' => 'days',
            'member_limit' => 0,
            'trainer_limit' => 0,
            'branch_limit' => 0,
            'trial_days' => 14,
            'features' => ['member_management', 'attendance', 'basic_payments', 'reports', 'analytics', 'email_notifications', 'activity_logs', 'workout_plans', 'theme_customization', 'merchandise_store', 'export_data', 'future_features'],
            'is_active' => true,
        ]);
        Subscription::create([
            'gym_id' => $gym->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'metadata' => ['trial' => false],
        ]);
        $owner = User::factory()->create([
            'role' => 'owner',
            'gym_id' => $gym->id,
        ]);

        $this->actingAs($owner);

        $this->get('/attendances')->assertOk();
        $this->get('/workout-plans')->assertOk();

        $service = app(\App\Services\SubscriptionAccessService::class);

        expect($service->canUseFeature('reports'))->toBeTrue()
            ->and($service->canUseFeature('attendance'))->toBeTrue()
            ->and($service->canUseFeature('workout_plans'))->toBeTrue()
            ->and($service->isEnterprise())->toBeTrue();
    });
});
