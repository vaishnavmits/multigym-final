<?php

namespace App\Providers;

use App\Models\Gym;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\Attendance;
use App\Models\WorkoutPlan;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\Branch;
use App\Models\GymSetting;
use App\Policies\GymPolicy;
use App\Policies\MemberPolicy;
use App\Policies\TrainerPolicy;
use App\Policies\AttendancePolicy;
use App\Policies\WorkoutPlanPolicy;
use App\Policies\MembershipPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\BranchPolicy;
use App\Policies\GymSettingPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Enums\Permission;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Gym::class => GymPolicy::class,
        Member::class => MemberPolicy::class,
        Trainer::class => TrainerPolicy::class,
        Attendance::class => AttendancePolicy::class,
        WorkoutPlan::class => WorkoutPlanPolicy::class,
        Membership::class => MembershipPolicy::class,
        Payment::class => PaymentPolicy::class,
        Notification::class => NotificationPolicy::class,
        Branch::class => BranchPolicy::class,
        GymSetting::class => GymSettingPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(function ($user, $ability) {
            if (method_exists($user, 'isPlatformAdmin') && $user->isPlatformAdmin()) {
                return true;
            }
        });

        Gate::define('reports.view', function ($user) {
            return $user->hasPermission(Permission::REPORTS_VIEW->value);
        });
    }
}
