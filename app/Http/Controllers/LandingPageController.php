<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use App\Models\Trainer;
use App\Models\Member;
use App\Models\Membership;

class LandingPageController extends Controller
{
    public function index()
    {
        // Fetch real data from database
        $gyms = Gym::where('status', 1)->get();
        $trainers = Trainer::where('status', 1)->limit(4)->get();
        $memberships = Membership::where('status', 1)->get();
        $totalMembers = Member::count();
        $totalTrainers = Trainer::count();
        
        // Get first gym's data for display
        $primaryGym = $gyms->first();

        return view('welcome', [
            'gyms' => $gyms,
            'trainers' => $trainers,
            'memberships' => $memberships,
            'totalMembers' => $totalMembers,
            'totalTrainers' => $totalTrainers,
            'primaryGym' => $primaryGym
        ]);
    }
}