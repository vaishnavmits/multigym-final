<?php

namespace App\Platform\Actions;

use App\Models\Branch;
use App\Models\FeatureUsage;
use App\Models\Gym;
use App\Models\GymSetting;
use App\Models\Membership;
use App\Models\NotificationTemplate;

class InitializeGymAction
{
    public function handle(Gym $gym): void
    {
        $this->createDefaultBranch($gym);
        $this->createDefaultSettings($gym);
        $this->createDefaultMembershipPlans($gym);
        $this->createDefaultFeatureUsage($gym);
        $this->createDefaultNotificationTemplates();
    }

    protected function createDefaultBranch(Gym $gym): void
    {
        Branch::firstOrCreate(
            ['gym_id' => $gym->id, 'name' => $gym->name . ' Main Branch'],
            [
                'address' => $gym->address,
                'phone' => $gym->phone,
                'email' => $gym->email,
                'status' => true,
            ]
        );
    }

    protected function createDefaultSettings(Gym $gym): void
    {
        GymSetting::firstOrCreate(
            ['gym_id' => $gym->id],
            [
                'logo' => null,
                'theme' => 'default',
                'currency' => 'USD',
                'timezone' => 'UTC',
                'business_hours' => 'Mon-Fri 06:00-22:00',
                'invoice_settings' => [
                    'tax_rate' => 0,
                    'show_logo' => true,
                    'footer_note' => 'Powered by MultiGym',
                ],
                'tax_rate' => 0,
                'language' => 'en',
            ]
        );
    }

    protected function createDefaultMembershipPlans(Gym $gym): void
    {
        $plans = [
            ['name' => 'Basic', 'duration' => 30, 'price' => 49.00, 'description' => 'Starter membership with core features.'],
            ['name' => 'Standard', 'duration' => 90, 'price' => 99.00, 'description' => 'Balanced plan for growing gyms.'],
            ['name' => 'Premium', 'duration' => 180, 'price' => 149.00, 'description' => 'Full-featured membership plan for high-volume operations.'],
        ];

        foreach ($plans as $plan) {
            Membership::firstOrCreate(
                ['gym_id' => $gym->id, 'name' => $plan['name']],
                [
                    'duration' => $plan['duration'],
                    'price' => $plan['price'],
                    'description' => $plan['description'],
                    'status' => true,
                ]
            );
        }
    }

    protected function createDefaultFeatureUsage(Gym $gym): void
    {
        $features = [
            ['feature_key' => 'member_management', 'usage_count' => 0],
            ['feature_key' => 'trainer_management', 'usage_count' => 0],
            ['feature_key' => 'payments', 'usage_count' => 0],
            ['feature_key' => 'workout_plans', 'usage_count' => 0],
        ];

        foreach ($features as $feature) {
            FeatureUsage::firstOrCreate(
                ['gym_id' => $gym->id, 'feature_key' => $feature['feature_key']],
                ['usage_count' => $feature['usage_count'], 'payload' => []]
            );
        }
    }

    protected function createDefaultNotificationTemplates(): void
    {
        $templates = [
            [
                'name' => 'Welcome Notification',
                'slug' => 'welcome-notification',
                'channel' => 'email',
                'subject' => 'Welcome to your new MultiGym account',
                'body' => 'Welcome to MultiGym. Your gym is now ready to manage members, trainers, and subscriptions.',
                'settings' => ['send_on' => 'registration'],
            ],
            [
                'name' => 'Trial Reminder',
                'slug' => 'trial-reminder',
                'channel' => 'email',
                'subject' => 'Your MultiGym trial is ending soon',
                'body' => 'Your 14-day trial is ending soon. Renew your plan to keep all features active.',
                'settings' => ['send_before_days' => 3],
            ],
            [
                'name' => 'Subscription Activated',
                'slug' => 'subscription-activated',
                'channel' => 'email',
                'subject' => 'Your subscription is active',
                'body' => 'Your subscription is active. You can now access the full gym management dashboard.',
                'settings' => ['send_on' => 'activation'],
            ],
        ];

        foreach ($templates as $template) {
            NotificationTemplate::firstOrCreate(
                ['slug' => $template['slug']],
                [
                    'name' => $template['name'],
                    'channel' => $template['channel'],
                    'subject' => $template['subject'],
                    'body' => $template['body'],
                    'settings' => $template['settings'],
                    'is_active' => true,
                ]
            );
        }
    }
}
