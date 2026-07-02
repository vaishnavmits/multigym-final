<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Gym;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    /*
    |---------------------------------
    | LIST MEMBERSHIPS
    |---------------------------------
    */
    public function index()
    {
        $memberships = Membership::with('gym')->get();

        return view('memberships.index', compact('memberships'));
    }

    /*
    |---------------------------------
    | CREATE FORM
    |---------------------------------
    */
    public function create()
    {
        $gyms = Gym::all();

        return view('memberships.create', compact('gyms'));
    }

    /*
    |---------------------------------
    | STORE MEMBERSHIP
    |---------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'gym_id' => 'required|exists:gyms,id',
            'name' => 'required|string|max:255',
            'duration' => 'required|numeric',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        Membership::create([
            'gym_id' => $request->gym_id,
            'name' => $request->name,
            'duration' => $request->duration,
            'price' => $request->price,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('memberships.index')
            ->with('success', 'Membership created successfully');
    }

    /*
    |---------------------------------
    | EDIT FORM
    |---------------------------------
    */
    public function edit(string $id)
    {
        $membership = Membership::findOrFail($id);
        $gyms = Gym::all();

        return view('memberships.edit', compact('membership', 'gyms'));
    }

    /*
    |---------------------------------
    | UPDATE MEMBERSHIP
    |---------------------------------
    */
    public function update(Request $request, string $id)
    {
        $membership = Membership::findOrFail($id);

        $request->validate([
            'gym_id' => 'required|exists:gyms,id',
            'name' => 'required|string|max:255',
            'duration' => 'required|numeric',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $membership->update([
            'gym_id' => $request->gym_id,
            'name' => $request->name,
            'duration' => $request->duration,
            'price' => $request->price,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('memberships.index')
            ->with('success', 'Membership updated successfully');
    }

    /*
    |---------------------------------
    | DELETE MEMBERSHIP
    |---------------------------------
    */
    public function destroy(string $id)
    {
        Membership::findOrFail($id)->delete();

        return redirect()
            ->route('memberships.index')
            ->with('success', 'Membership deleted successfully');
    }
}