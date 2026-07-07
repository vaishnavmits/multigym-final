<?php

namespace App\Http\Controllers\Platform\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Platform\StoreGymRequest;
use App\Http\Requests\Platform\StorePlanRequest;
use App\Models\Gym;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;

class PlatformAdminController extends Controller
{
    public function dashboard()
    {
        $activeUsers = User::where('role', '!=', 'super_admin')->count();
        $registeredGyms = Gym::count();
        $trialGyms = Gym::where('status', true)->count();
        $paidGyms = Subscription::where('status', 'active')->count();
        $expiredGyms = Subscription::where('status', 'expired')->count();
        $activePlans = SubscriptionPlan::where('is_active', true)->count();

        $gymRegistrations = collect();
        $monthlyActiveUsers = collect();
        $latestGyms = Gym::latest()->take(5)->get();
        $trialExpiries = Subscription::with('gym')->whereNotNull('ends_at')->latest('ends_at')->take(5)->get();
        $recentActivities = collect([
            ['title' => 'Platform access enabled', 'description' => 'Super admin access is active for all platform operations.', 'created_at' => now()->subMinutes(10)],
            ['title' => 'Gym registrations monitored', 'description' => 'The platform is tracking new gym signups and trial territories.', 'created_at' => now()->subHours(3)],
        ]);

        return view('platform.admin.dashboard', compact(
            'activeUsers',
            'registeredGyms',
            'trialGyms',
            'paidGyms',
            'expiredGyms',
            'activePlans',
            'gymRegistrations',
            'monthlyActiveUsers',
            'latestGyms',
            'trialExpiries',
            'recentActivities'
        ));
    }

    public function gyms()
    {
        $gyms = Gym::with(['users', 'subscriptions.plan'])->latest()->get();

        return view('platform.admin.gyms.index', compact('gyms'));
    }

    public function createGym()
    {
        $owners = User::where('role', 'owner')->get();
        $plans = SubscriptionPlan::where('is_active', true)->get();

        return view('platform.admin.gyms.create', compact('owners', 'plans'));
    }

    public function storeGym(StoreGymRequest $request)
    {
        $data = $request->validated();

        $gym = Gym::create($data + ['status' => (bool) ($data['status'] ?? true)]);

        if (!empty($data['owner_id'])) {
            User::find($data['owner_id'])->update(['gym_id' => $gym->id]);
        }

        if (!empty($data['plan_id'])) {
            Subscription::create([
                'gym_id' => $gym->id,
                'plan_id' => $data['plan_id'],
                'status' => 'active',
                'starts_at' => now()->toDateString(),
                'ends_at' => now()->addMonth()->toDateString(),
            ]);
        }

        return redirect()->route('platform.gyms')->with('success', 'Gym created successfully.');
    }

    public function showGym(Gym $gym)
    {
        return view('platform.admin.gyms.show', compact('gym'));
    }

    public function editGym(Gym $gym)
    {
        $owners = User::where('role', 'owner')->get();
        $plans = SubscriptionPlan::where('is_active', true)->get();

        return view('platform.admin.gyms.edit', compact('gym', 'owners', 'plans'));
    }

    public function updateGym(StoreGymRequest $request, Gym $gym)
    {
        $data = $request->validated();

        $gym->update($data + ['status' => (bool) ($data['status'] ?? true)]);

        if (!empty($data['owner_id'])) {
            User::where('gym_id', $gym->id)->where('role', 'owner')->update(['gym_id' => null]);
            User::find($data['owner_id'])->update(['gym_id' => $gym->id]);
        }

        return redirect()->route('platform.gyms')->with('success', 'Gym updated successfully.');
    }

    public function toggleGymStatus(Gym $gym)
    {
        $gym->update(['status' => ! $gym->status]);

        return redirect()->route('platform.gyms')->with('success', 'Gym status updated successfully.');
    }

    public function destroyGym(Gym $gym)
    {
        $gym->delete();

        return redirect()->route('platform.gyms')->with('success', 'Gym deleted successfully.');
    }

    public function plans()
    {
        $plans = SubscriptionPlan::latest()->get();

        return view('platform.admin.plans.index', compact('plans'));
    }

    public function createPlan()
    {
        return view('platform.admin.plans.create');
    }

    public function storePlan(StorePlanRequest $request)
    {
        $data = $request->validated();

        SubscriptionPlan::create([
            'name' => $data['name'],
            'slug' => str($data['name'])->slug()->toString(),
            'price' => $data['price'],
            'billing_interval' => $data['billing_interval'],
            'interval_unit' => $data['interval_unit'],
            'gym_limit' => $data['gym_limit'] ?? null,
            'member_limit' => $data['member_limit'] ?? null,
            'trainer_limit' => $data['trainer_limit'] ?? null,
            'features' => is_array($data['features'] ?? null) ? $data['features'] : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($data['features'] ?? ''))))),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        return redirect()->route('platform.plans')->with('success', 'Plan created successfully.');
    }

    public function editPlan(SubscriptionPlan $plan)
    {
        return view('platform.admin.plans.edit', compact('plan'));
    }

    public function updatePlan(StorePlanRequest $request, SubscriptionPlan $plan)
    {
        $data = $request->validated();

        $plan->update([
            'name' => $data['name'],
            'slug' => str($data['name'])->slug()->toString(),
            'price' => $data['price'],
            'billing_interval' => $data['billing_interval'],
            'interval_unit' => $data['interval_unit'],
            'gym_limit' => $data['gym_limit'] ?? null,
            'member_limit' => $data['member_limit'] ?? null,
            'trainer_limit' => $data['trainer_limit'] ?? null,
            'features' => is_array($data['features'] ?? null) ? $data['features'] : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($data['features'] ?? ''))))),
            'is_active' => (bool) ($data['is_active'] ?? true),
        ]);

        return redirect()->route('platform.plans')->with('success', 'Plan updated successfully.');
    }

    public function destroyPlan(SubscriptionPlan $plan)
    {
        $plan->delete();

        return redirect()->route('platform.plans')->with('success', 'Plan deleted successfully.');
    }

    public function subscriptions()
    {
        $subscriptions = Subscription::with(['gym', 'plan'])->latest()->get();

        return view('platform.admin.subscriptions.index', compact('subscriptions'));
    }

    public function users()
    {
        $users = User::latest()->get();

        return view('platform.admin.users.index', compact('users'));
    }

    public function settings()
    {
        return view('platform.admin.settings');
    }

    public function reports()
    {
        return view('platform.admin.reports');
    }
}
