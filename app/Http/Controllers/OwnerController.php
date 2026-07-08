<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Gym;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OwnerController extends Controller
{
    public function index()
    {
        $owners = User::where('role', 'owner')->get();
        return view('owners.index', compact('owners'));
    }

    public function create()
    {
        $gyms = Gym::all();

        return view('owners.create', compact('gyms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'gym_id' => 'required|exists:gyms,id',
        ]);

        $plainPassword = $request->password;

        $owner = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => 'owner',
            'gym_id' => $request->gym_id,
        ]);

        return redirect()->route('owners.index')
            ->with('success', 'Owner created successfully')
            ->with('credentials', [
                'id' => $owner->id,
                'name' => $owner->name,
                'email' => $owner->email,
                'password' => $plainPassword,
            ]);
    }

    public function show(string $id)
    {
        $owner = User::where('role', 'owner')->findOrFail($id);
        return view('owners.show', compact('owner'));
    }

    public function edit(string $id)
    {
        $owner = User::where('role', 'owner')->findOrFail($id);
        $gyms = Gym::all();

        return view('owners.edit', compact('owner', 'gyms'));
    }

    public function update(Request $request, string $id)
    {
        $owner = User::where('role', 'owner')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'gym_id' => 'required|exists:gyms,id',
        ]);

        $owner->update([
            'name' => $request->name,
            'email' => $request->email,
            'gym_id' => $request->gym_id,
        ]);

        return redirect()->route('owners.index')
            ->with('success', 'Owner updated successfully');
    }

    public function destroy(string $id)
    {
        $owner = User::where('role', 'owner')->findOrFail($id);
        $owner->delete();

        return redirect()->route('owners.index')
            ->with('success', 'Owner deleted successfully');
    }
}