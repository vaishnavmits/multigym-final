<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlatformDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Determine gyms for this customer
        if ($user->isPlatformAdmin()) {
            $gyms = Gym::withCount(['members', 'trainers', 'branches'])->get();
        } else {
            // Find gyms for which this user's email is the owner email
            $ownerGymIds = \App\Models\User::where('email', $user->email)
                ->where('role', 'owner')
                ->pluck('gym_id')
                ->filter()
                ->unique()
                ->values();

            $gyms = Gym::withCount(['members', 'trainers', 'branches'])
                ->whereIn('id', $ownerGymIds->toArray())
                ->get();
        }

        // Current subscription summary (if single gym, show first)
        $subscription = null;
        if ($gyms->count() > 0) {
            $firstGym = $gyms->first();
            $subscription = Subscription::where('gym_id', $firstGym->id)->latest()->first();
        }

        return view('platform.dashboard.index', compact('gyms', 'subscription'));
    }

    public function launchGym(Request $request, Gym $gym)
    {
        // Find an owner user for this gym
        $owner = \App\Models\User::where('gym_id', $gym->id)
            ->where('role', 'owner')
            ->first();

        if (! $owner) {
            return redirect()->back()->with('error', 'Owner account not found for this gym.');
        }

        // Authenticate as the owner to load tenant context
        Auth::login($owner);
        $request->session()->regenerate();

        return redirect()->route('owner.dashboard');
    }
}
