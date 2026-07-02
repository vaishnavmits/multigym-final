<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\Gym;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TrainerController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'owner') {
            $trainers = Trainer::where('gym_id', auth()->user()->gym_id)->get();
        } else {
            $trainers = Trainer::all();
        }
        return view('trainers.index', compact('trainers'));
    }

    public function create()
    {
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

        $gymId = (auth()->user()->role === 'owner')
            ? auth()->user()->gym_id
            : $request->gym_id;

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

    public function show(string $id)
    {
        $trainer = Trainer::findOrFail($id);
        return view('trainers.show', compact('trainer'));
    }

    public function edit(string $id)
    {
        $trainer = Trainer::findOrFail($id);
        $gyms = Gym::all();
        return view('trainers.edit', compact('trainer', 'gyms'));
    }

    public function update(Request $request, string $id)
    {
        $trainer = Trainer::findOrFail($id);

        $gymId = (auth()->user()->role === 'owner')
            ? auth()->user()->gym_id
            : $request->gym_id;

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

    public function destroy(string $id)
    {
        $trainer = Trainer::findOrFail($id);

        if ($trainer->user_id) {
            User::find($trainer->user_id)?->delete();
        }

        $trainer->delete();

        return redirect()->route('trainers.index')
            ->with('success', 'Trainer Deleted Successfully');
    }
}