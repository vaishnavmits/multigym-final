<?php

namespace App\Platform\Actions;

use App\Models\Gym;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use Carbon\Carbon;

class AssignTrialSubscriptionAction
{
    public function handle(Gym $gym): Subscription
    {
        $plan = SubscriptionPlan::firstOrCreate(
            ['slug' => 'basic-trial'],
            [
                'name' => 'Basic Trial',
                'price' => 0.00,
                'billing_interval' => 14,
                'interval_unit' => 'days',
                'member_limit' => 100,
                'trainer_limit' => 5,
                'branch_limit' => 1,
                'trial_days' => 14,
                'description' => 'Starter access for new gyms during the trial period.',
                'features' => [
                    'member_management',
                    'attendance',
                    'basic_payments',
                ],
                'is_active' => true,
            ]
        );

        return Subscription::create([
            'gym_id' => $gym->id,
            'plan_id' => $plan->id,
            'status' => 'trial',
            'starts_at' => Carbon::today(),
            'ends_at' => Carbon::today()->addDays(14),
            'metadata' => ['trial' => true, 'plan' => 'basic_trial'],
        ]);
    }
}
