<?php

namespace App\Http\Controllers;

use App\Models\Gym;

class AdminController extends Controller
{
    public function index()
    {
        $gyms = Gym::withCount([
            'members',
            'trainers' => function ($query) {
                $query->where('status', 1);
            }
        ])->get();

        return view(
            'admin.index',
            compact('gyms')
        );
    }
}