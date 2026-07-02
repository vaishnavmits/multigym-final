<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Gym;
use App\Models\Membership;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class MemberController extends Controller
{
    /*
    |-----------------------------------------
    | LIST MEMBERS
    |-----------------------------------------
    */
    public function index()
    {
        $user = auth()->user();

        if (in_array($user->role, ['admin', 'super_admin'])) {
            $members = Member::with(['gym', 'membership'])->get();
        } else {
            $members = Member::with(['gym', 'membership'])
                ->where('gym_id', $user->gym_id)
                ->get();
        }

        return view('members.index', compact('members'));
    }

    /*
    |-----------------------------------------
    | CREATE FORM
    |-----------------------------------------
    */
    public function create()
    {
        $user = auth()->user();

        // Only admins and owners can create members, not trainers
        if ($user->role === 'trainer') {
            return redirect()->route('members.index')->with('error', 'Trainers cannot create members');
        }

        $gyms = Gym::all();
        $memberships = Membership::all();

        return view('members.create', compact('gyms', 'memberships'));
    }

    /*
    |-----------------------------------------
    | STORE MEMBER
    |-----------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'required',
            'membership_id' => 'required|exists:memberships,id',
            'join_date' => 'nullable|date',
        ]);

        $user = auth()->user();

        $gymId = ($user->role === 'admin')
            ? $request->gym_id
            : $user->gym_id;

        if (!$gymId) {
            return back()->with('error', 'Gym not assigned.');
        }

        $membership = Membership::findOrFail($request->membership_id);

        // AUTO JOIN DATE
        $joinDate = $request->join_date ?? now()->toDateString();

        // AUTO EXPIRY DATE (based on membership duration)
        $expiryDate = Carbon::parse($joinDate)
            ->addDays($membership->duration);

        // PASSWORD: typed by whoever creates this member (mandatory)
        $plainPassword = $request->password;

        // CREATE USER
        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($plainPassword),
            'role' => 'member',
            'gym_id' => $gymId,
        ]);

        // CREATE MEMBER
        Member::create([
            'user_id' => $newUser->id,
            'gym_id' => $gymId,
            'membership_id' => $request->membership_id,

            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'dob' => $request->dob,
            'gender' => $request->gender,

            'status' => 1,

            'join_date' => $joinDate,
            'expiry_date' => $expiryDate,
        ]);

        return redirect()->route('members.index')
            ->with('success', 'Member Added Successfully')
            ->with('credentials', [
                'id' => $newUser->id,
                'name' => $newUser->name,
                'email' => $newUser->email,
                'password' => $plainPassword,
            ]);
    }

    /*
    |-----------------------------------------
    | SHOW MEMBER
    |-----------------------------------------
    */
    public function show($id)
    {
        $member = Member::with(['gym', 'membership'])->findOrFail($id);

        return view('members.show', compact('member'));
    }

    /*
    |-----------------------------------------
    | EDIT MEMBER
    |-----------------------------------------
    */
    public function edit($id)
    {
        $user = auth()->user();

        // Only admins and owners can edit members, not trainers
        if ($user->role === 'trainer') {
            return redirect()->route('members.index')->with('error', 'Trainers cannot edit members');
        }

        $member = Member::findOrFail($id);
        $gyms = Gym::all();
        $memberships = Membership::all();

        return view('members.edit', compact('member', 'gyms', 'memberships'));
    }

    /*
    |-----------------------------------------
    | UPDATE MEMBER
    |-----------------------------------------
    */
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        $member = Member::findOrFail($id);

        // Only admins and owners can update members, not trainers
        if ($user->role === 'trainer') {
            return redirect()->route('members.index')->with('error', 'Trainers cannot update members');
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $member->user_id,
            'phone' => 'required',
            'membership_id' => 'required|exists:memberships,id',
            'join_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
        ]);

        $gymId = ($user->role === 'admin')
            ? ($request->gym_id ?: $member->gym_id)
            : $member->gym_id;

        $membership = Membership::findOrFail($request->membership_id);

        $joinDate = $request->join_date ?? $member->join_date ?? now()->toDateString();

        // Respect a manually edited expiry date from the form.
        // Only auto-calculate from join date + membership duration if none was submitted.
        $expiryDate = $request->filled('expiry_date')
            ? $request->expiry_date
            : Carbon::parse($joinDate)->addDays($membership->duration);

        $member->update([
            'gym_id' => $gymId,
            'membership_id' => $request->membership_id,

            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'dob' => $request->dob,
            'gender' => $request->gender,

            'status' => $request->status ?? 1,

            'join_date' => $joinDate,
            'expiry_date' => $expiryDate,
        ]);

        if ($member->user) {
            $member->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('members.index')
            ->with('success', 'Member Updated Successfully');
    }

    /*
    |-----------------------------------------
    | DELETE MEMBER
    |-----------------------------------------
    */
    public function destroy($id)
    {
        $user = auth()->user();

        // Only admins and owners can delete members, not trainers
        if ($user->role === 'trainer') {
            return redirect()->route('members.index')->with('error', 'Trainers cannot delete members');
        }

        $member = Member::findOrFail($id);

        if ($member->user_id) {
            User::find($member->user_id)?->delete();
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Member Deleted Successfully');
    }
}
