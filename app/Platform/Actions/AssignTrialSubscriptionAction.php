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
                'features' => [
                    'gym_dashboard',
                    'member_management',
                    'trainer_management',
                    'trial_support',
                ],
                'is_active' => true,
            ]
        );

        return Subscription::create([
            'gym_id' => $gym->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => Carbon::today(),
            'ends_at' => Carbon::today()->addDays(14),
            'metadata' => ['trial' => true, 'plan' => 'basic_trial'],
        ]);
    }
}
