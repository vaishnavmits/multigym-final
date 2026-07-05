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

        $this->authorize('reports.view');

        $baseQuery = fn($model) => $user->isPlatformAdmin() ? $model : $model->where('gym_id', $user->gym_id);

        // Members
        $totalMembers = $baseQuery(Member::query())->count();

        $activeMembers = $baseQuery(Member::query())->where('status', 1)->count();

        $inactiveMembers = $baseQuery(Member::query())->where('status', 0)->count();

        // Trainers
        $totalTrainers = $baseQuery(Trainer::query())->count();

        // Attendance (today)
        $todayAttendance = $baseQuery(Attendance::query())->whereDate('created_at', now()->toDateString())->count();

        // Revenue
        $totalRevenue = $baseQuery(Payment::query())->where('status', 1)->sum('amount');

        $pendingRevenue = $baseQuery(Payment::query())->where('status', 0)->sum('amount');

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