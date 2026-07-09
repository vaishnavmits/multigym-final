<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlansSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Starter',
                'slug' => 'starter',
                'price' => 999.00,
                'billing_interval' => 30,
                'interval_unit' => 'days',
                'member_limit' => 100,
                'trainer_limit' => 5,
                'branch_limit' => 1,
                'trial_days' => 14,
                'description' => 'Core member, attendance and payment management for growing gyms.',
                'features' => ['member_management', 'attendance', 'basic_payments'],
                'is_active' => true,
            ],
            [
                'name' => 'Professional',
                'slug' => 'professional',
                'price' => 2499.00,
                'billing_interval' => 30,
                'interval_unit' => 'days',
                'member_limit' => 500,
                'trainer_limit' => 20,
                'branch_limit' => 3,
                'trial_days' => 14,
                'description' => 'Reports, analytics, email notifications and activity logs.',
                'features' => ['member_management', 'attendance', 'basic_payments', 'reports', 'analytics', 'email_notifications', 'activity_logs', 'whatsapp_receipt_sharing', 'advanced_dashboard', 'workout_plans'],
                'is_active' => true,
            ],
            [
                'name' => 'Enterprise',
                'slug' => 'enterprise',
                'price' => 4999.00,
                'billing_interval' => 30,
                'interval_unit' => 'days',
                'member_limit' => null,
                'trainer_limit' => null,
                'branch_limit' => null,
                'trial_days' => 14,
                'description' => 'Everything enabled including theme customization, merchandise store and export data.',
                'features' => ['member_management', 'attendance', 'basic_payments', 'reports', 'analytics', 'email_notifications', 'activity_logs', 'whatsapp_receipt_sharing', 'advanced_dashboard', 'workout_plans', 'theme_customization', 'merchandise_store', 'export_data', 'future_features'],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
