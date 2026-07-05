<?php

namespace App\Http\Controllers\Platform;

use App\Http\Controllers\Controller;
use App\Models\Gym;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoController extends Controller
{
    public function index()
    {
        return view('platform.landing.demo-preview');
    }

    public function login(): RedirectResponse
    {
        $gym = Gym::firstOrCreate(
            ['name' => 'Northstar Demo Gym'],
            [
                'uuid' => Str::uuid()->toString(),
                'email' => 'demo@multigym.app',
                'phone' => '555-0101',
                'address' => '123 Demo Avenue',
                'status' => true,
            ]
        );

        $owner = User::firstOrCreate(
            ['email' => 'demo-owner@multigym.app'],
            [
                'name' => 'Demo Owner',
                'password' => Hash::make('demo1234'),
                'role' => 'owner',
                'gym_id' => $gym->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'demo-trainer@multigym.app'],
            [
                'name' => 'Demo Trainer',
                'password' => Hash::make('demo1234'),
                'role' => 'trainer',
                'gym_id' => $gym->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'demo-member@multigym.app'],
            [
                'name' => 'Demo Member',
                'password' => Hash::make('demo1234'),
                'role' => 'member',
                'gym_id' => $gym->id,
            ]
        );

        Auth::login($owner);

        return redirect()->route('platform.dashboard');
    }
}
