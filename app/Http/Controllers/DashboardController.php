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

        // Return empty dashboard for users without gym context
        if (!$user->isPlatformAdmin() && !$user->gym_id) {
            return view('dashboard', [
                'user' => $user,
                'role' => $role,
                'totalOwners' => 0,
                'totalGyms' => 0,
                'totalMembers' => 0,
                'totalTrainers' => 0,
                'totalMemberships' => 0,
                'todayAttendance' => 0,
                'totalRevenue' => 0,
                'todayRevenue' => 0,
                'monthlyRevenue' => 0,
                'yearlyRevenue' => 0,
                'pendingRevenue' => 0,
                'totalWorkoutPlans' => 0,
                'expiringMembers' => [],
                'memberProfile' => null,
                'charts' => [],
            ]);
        }

        // Only apply gym_id filter if user has a gym_id
        $baseQuery = fn($model) => $user->isPlatformAdmin() ? $model : $model->where('gym_id', $user->gym_id);

        /*
        |-----------------------------
        | BASIC COUNTS
        |-----------------------------
        */
        // Gyms table doesn't have gym_id column, handle separately
        $totalGyms = $user->isPlatformAdmin() ? Gym::count() : 1;
        $totalOwners = User::where('role', 'owner')->count();
        $totalMembers = $baseQuery(Member::query())->count();
        $totalTrainers = $baseQuery(Trainer::query())->count();
        $totalMemberships = $baseQuery(Membership::query())->count();
        $todayAttendance = $baseQuery(Attendance::query())->whereDate('date', today())->count();
        $totalWorkoutPlans = $baseQuery(WorkoutPlan::query())->count();

        /*
        |-----------------------------
        | REVENUE ANALYTICS
        |-----------------------------
        */
        $totalRevenue = $baseQuery(Payment::query())->where('status', 1)->sum('amount');

        $todayRevenue = $baseQuery(Payment::query())->where('status', 1)
            ->whereDate('payment_date', today())
            ->sum('amount');

        $monthlyRevenue = $baseQuery(Payment::query())->where('status', 1)
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $yearlyRevenue = $baseQuery(Payment::query())->where('status', 1)
            ->whereYear('payment_date', now()->year)
            ->sum('amount');

        $pendingRevenue = $baseQuery(Payment::query())->where('status', 0)->sum('amount');

        /*
        |-----------------------------
        | EXPIRING MEMBERS (NEXT 7 DAYS)
        |-----------------------------
        */
        $expiringMembers = $baseQuery(Member::query())->whereDate('expiry_date', '>=', now())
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