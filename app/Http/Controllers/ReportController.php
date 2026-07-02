<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Trainer;
use App\Models\Attendance;
use App\Models\Payment;

class ReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $gymId = $user->role === 'owner' ? $user->gym_id : null;

        // Members
        $totalMembers = Member::when($gymId, fn($query) => $query->where('gym_id', $gymId))->count();

        $activeMembers = Member::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->where('status', 1)
            ->count();

        $inactiveMembers = Member::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->where('status', 0)
            ->count();

        // Trainers
        $totalTrainers = Trainer::when($gymId, fn($query) => $query->where('gym_id', $gymId))->count();

        // Attendance
        $todayAttendance = Attendance::when($gymId, fn($query) => $query->whereHas('member', fn($sub) => $sub->where('gym_id', $gymId)))->count();

        // Revenue
        $totalRevenue = Payment::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->where('status', 1)
            ->sum('amount');

        $pendingRevenue = Payment::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->where('status', 0)
            ->sum('amount');

        return view(
            'reports.index',
            compact(
                'totalMembers',
                'activeMembers',
                'inactiveMembers',
                'totalTrainers',
                'todayAttendance',
                'totalRevenue',
                'pendingRevenue'
            )
        );
    }
}