<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\Gym;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TrainerController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(\App\Models\Trainer::class, 'trainer');
    }
    public function index()
    {
        $trainers = Trainer::all();

        return view('trainers.index', compact('trainers'));
    }

    public function create()
    {
        $this->authorize('create', \App\Models\Trainer::class);

        $gyms = Gym::all();

        return view('trainers.create', compact('gyms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'required',
            'specialization' => 'required'
        ]);

        $this->authorize('create', \App\Models\Trainer::class);

        $gymId = auth()->user()->isPlatformAdmin() ? $request->gym_id : auth()->user()->gym_id;

        if (!$gymId) {
            return back()->withInput()->with('error', 'Please assign a gym first.');
        }

        $plainPassword = $request->password;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => 'trainer',
            'gym_id' => $gymId
        ]);

        Trainer::create([
            'user_id' => $user->id,
            'gym_id' => $gymId,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'specialization' => $request->specialization,
            'status' => $request->status ?? 1
        ]);

        return redirect()->route('trainers.index')
            ->with('success', 'Trainer Created Successfully')
            ->with('credentials', [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ]);
    }

    public function show(Trainer $trainer)
    {
        return view('trainers.show', compact('trainer'));
    }

    public function edit(Trainer $trainer)
    {
        $gyms = Gym::all();

        return view('trainers.edit', compact('trainer', 'gyms'));
    }

    public function update(Request $request, Trainer $trainer)
    {
        $this->authorize('update', $trainer);

        $gymId = auth()->user()->isPlatformAdmin() ? $request->gym_id : auth()->user()->gym_id;

        $trainer->update([
            'gym_id' => $gymId,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'specialization' => $request->specialization,
            'status' => $request->status
        ]);

        return redirect()->route('trainers.index')
            ->with('success', 'Trainer Updated Successfully');
    }

    public function destroy(Trainer $trainer)
    {
        $this->authorize('delete', $trainer);

        if ($trainer->user_id) {
            User::find($trainer->user_id)?->delete();
        }

        $trainer->delete();

        return redirect()->route('trainers.index')
            ->with('success', 'Trainer Deleted Successfully');
    }
}