<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use Illuminate\Http\Request;

class GymController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    $gyms = Gym::all();

    return view('gyms.index', compact('gyms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('gyms.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    Gym::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'status' => true
    ]);

    return redirect()->route('gyms.index');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
{
    $gym = Gym::findOrFail($id);

    return view('gyms.show', compact('gym'));
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $gym = Gym::findOrFail($id);

    return view('gyms.edit', compact('gym'));
}



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'address' => 'required'
    ]);

    $gym = Gym::findOrFail($id);

    $gym->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
    ]);

    return redirect()->route('gyms.index')
                     ->with('success', 'Gym updated successfully');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gym = Gym::findOrFail($id);
        $gym->delete();

        return redirect()->route('gyms.index')
            ->with('success', 'Gym deleted successfully');
    }
}