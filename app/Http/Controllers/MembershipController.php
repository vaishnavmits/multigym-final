<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Gym;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(\App\Models\Membership::class, 'membership');
    }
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
        $this->authorize('create', \App\Models\Membership::class);

        $gyms = Gym::all();

        return view('memberships.create', compact('gyms'));
    }

    /*
    |---------------------------------
        $gyms = available_gyms();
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

        $this->authorize('create', \App\Models\Membership::class);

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
    public function edit(Membership $membership)
    {
        $this->authorize('update', $membership);

        $gyms = Gym::all();

        return view('memberships.edit', compact('membership', 'gyms'));
    }

    /*
    |---------------------------------
    | UPDATE MEMBERSHIP
    |---------------------------------
        $gyms = available_gyms();
    public function update(Request $request, Membership $membership)
    {
        $this->authorize('update', $membership);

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
    public function destroy(Membership $membership)
    {
        $this->authorize('delete', $membership);

        $membership->delete();

        return redirect()
            ->route('memberships.index')
            ->with('success', 'Membership deleted successfully');
    }
}