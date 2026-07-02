<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use App\Models\Member;
use App\Models\Trainer;
use App\Models\User;
use App\Models\Membership;
use App\Models\Attendance;
use App\Models\Payment;
use App\Models\WorkoutPlan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role;

        /*
        |-----------------------------
        | BASIC COUNTS
        |-----------------------------
        */
        $totalGyms = Gym::count();
        $totalOwners = User::where('role', 'owner')->count();
        $totalMembers = Member::count();
        $totalTrainers = Trainer::count();
        $totalMemberships = Membership::count();
        $todayAttendance = Attendance::whereDate('date', today())->count();
        $totalWorkoutPlans = WorkoutPlan::count();

        /*
        |-----------------------------
        | REVENUE ANALYTICS
        |-----------------------------
        */
        $totalRevenue = Payment::where('status', 1)->sum('amount');

        $todayRevenue = Payment::where('status', 1)
            ->whereDate('payment_date', today())
            ->sum('amount');

        $monthlyRevenue = Payment::where('status', 1)
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $yearlyRevenue = Payment::where('status', 1)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $pendingRevenue = Payment::where('status', 0)->sum('amount');

        /*
        |-----------------------------
        | EXPIRING MEMBERS (NEXT 7 DAYS)
        |-----------------------------
        */
        $expiringMembers = Member::whereDate('expiry_date', '>=', now())
            ->whereDate('expiry_date', '<=', now()->addDays(7))
            ->get()
            ->map(function ($member) {
                $days = now()->diffInDays($member->expiry_date, false);
                $member->days_left = max(0, $days);
                return $member;
            });

        /*
        |-----------------------------
        | MEMBER PROFILE
        |-----------------------------
        */
        $memberProfile = null;

        if ($role === 'member') {
            $memberProfile = Member::where('email', $user->email)->first();
        }

        return view('dashboard', compact(
            'user',
            'role',
            'totalOwners',
            'totalGyms',
            'totalMembers',
            'totalTrainers',
            'totalMemberships',
            'todayAttendance',
            'totalRevenue',
            'todayRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'pendingRevenue',
            'totalWorkoutPlans',
            'expiringMembers',
            'memberProfile'
        ));
    }
}