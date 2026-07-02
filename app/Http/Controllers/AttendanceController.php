<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (in_array($user->role, ['admin', 'super_admin'])) {
            $attendances = Attendance::with('member')->latest()->get();
        } else {
            // Get attendances only for members in the current user's gym
            $attendances = Attendance::whereHas('member', function ($query) use ($user) {
                $query->where('gym_id', $user->gym_id);
            })->with('member')->latest()->get();
        }

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $user = auth()->user();

        if (in_array($user->role, ['admin', 'super_admin'])) {
            $members = Member::all();
        } else {
            // Only show members from the current user's gym
            $members = Member::where('gym_id', $user->gym_id)->get();
        }

        return view('attendances.create', compact('members'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $member = Member::findOrFail($request->member_id);

        // Check if user has access to this member
        if (!in_array($user->role, ['admin', 'super_admin']) && $member->gym_id !== $user->gym_id) {
            return redirect()->route('attendances.index')->with('error', 'Unauthorized access');
        }

        Attendance::create([
            'member_id' => $request->member_id,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out
        ]);

        return redirect()->route('attendances.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $user = auth()->user();
        $attendance = Attendance::findOrFail($id);
        $member = $attendance->member;

        // Check if user has access to this attendance
        if (!in_array($user->role, ['admin', 'super_admin']) && $member->gym_id !== $user->gym_id) {
            return redirect()->route('attendances.index')->with('error', 'Unauthorized access');
        }

        if (in_array($user->role, ['admin', 'super_admin'])) {
            $members = Member::all();
        } else {
            $members = Member::where('gym_id', $user->gym_id)->get();
        }

        return view(
            'attendances.edit',
            compact('attendance','members')
        );
    }

    public function update(Request $request, string $id)
    {
        $user = auth()->user();
        $attendance = Attendance::findOrFail($id);
        $member = Member::findOrFail($request->member_id);

        // Check if user has access to this attendance and member
        if (!in_array($user->role, ['admin', 'super_admin']) && $member->gym_id !== $user->gym_id) {
            return redirect()->route('attendances.index')->with('error', 'Unauthorized access');
        }

        $attendance->update([
            'member_id' => $request->member_id,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out
        ]);

        return redirect()->route('attendances.index');
    }

    public function destroy(string $id)
    {
        $user = auth()->user();
        $attendance = Attendance::findOrFail($id);
        $member = $attendance->member;

        // Check if user has access to this attendance
        if (!in_array($user->role, ['admin', 'super_admin']) && $member->gym_id !== $user->gym_id) {
            return redirect()->route('attendances.index')->with('error', 'Unauthorized access');
        }

        $attendance->delete();

        return redirect()->route('attendances.index');
    }
}
