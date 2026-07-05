<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class RevenueController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $todayRevenue = Payment::whereDate('payment_date', now())
            ->where('status', 1)
            ->sum('amount');

        $monthlyRevenue = Payment::whereMonth('payment_date', now()->month)
            ->whereYear('payment_date', now()->year)
            ->where('status', 1)
            ->sum('amount');

        $yearlyRevenue = Payment::whereYear('payment_date', now()->year)
            ->where('status', 1)
            ->sum('amount');

        $totalRevenue = Payment::where('status', 1)
            ->sum('amount');

        $pendingRevenue = Payment::where('status', 0)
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