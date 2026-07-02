<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class RevenueController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $gymId = $user->role === 'owner' ? $user->gym_id : null;

        $todayRevenue = Payment::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->whereDate('payment_date', now())
            ->where('status', 1)
            ->sum('amount');

        $monthlyRevenue = Payment::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->where('status', 1)
            ->sum('amount');

        $yearlyRevenue = Payment::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->whereYear('payment_date', now()->year)
            ->where('status', 1)
            ->sum('amount');

        $totalRevenue = Payment::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->where('status', 1)
            ->sum('amount');

        $pendingRevenue = Payment::when($gymId, fn($query) => $query->where('gym_id', $gymId))
            ->where('status', 0)
            ->sum('amount');

        return view('revenue.index', compact(
            'todayRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'totalRevenue',
            'pendingRevenue'
        ));
    }
}