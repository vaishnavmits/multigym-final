<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Gym;
use App\Models\Member;
use App\Models\SubscriptionPlan;
use App\Models\Trainer;

class LandingPageController extends Controller
{
    public function index()
    {
        $activeGyms = Gym::where('status', 1)->count();
        $activeMembers = Member::where('status', 1)->count();
        $activeTrainers = Trainer::where('status', 1)->count();
        $activeBranches = Branch::where('status', 1)->count();

        $plans = SubscriptionPlan::where('is_active', true)->get();
        if ($plans->isEmpty()) {
            $plans = SubscriptionPlan::all();
        }

        $features = [
            ['name' => 'Gyms', 'description' => 'Manage gym locations, tenancy and operational configuration.'],
            ['name' => 'Branches', 'description' => 'Track branch details, facilities and branch-specific workflows.'],
            ['name' => 'Members', 'description' => 'Record member profiles, subscriptions and attendance status.'],
            ['name' => 'Trainers', 'description' => 'Manage trainer profiles, assignments and program ownership.'],
            ['name' => 'Memberships', 'description' => 'Create plans, manage renewals and control expiry settings.'],
            ['name' => 'Attendances', 'description' => 'Log member check-ins and attendance across every location.'],
            ['name' => 'Workout plans', 'description' => 'Build workout plans and assign them to members.'],
            ['name' => 'Payments', 'description' => 'Capture payments and reconcile billing records.'],
            ['name' => 'Subscriptions', 'description' => 'Manage tenant subscription plans, billing intervals and access.'],
        ];

        $dashboardMetrics = [
            ['label' => 'Active gyms', 'value' => $activeGyms],
            ['label' => 'Active members', 'value' => $activeMembers],
            ['label' => 'Active trainers', 'value' => $activeTrainers],
            ['label' => 'Branches', 'value' => $activeBranches],
        ];

        return view('welcome', compact('plans', 'features', 'dashboardMetrics'));
    }
}