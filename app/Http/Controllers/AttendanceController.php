<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Member;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(\App\Models\Attendance::class, 'attendance');
    }
    public function index()
    {
        $attendances = Attendance::with('member')->latest()->get();

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $this->authorize('mark', \App\Models\Member::class);

        $members = Member::all();

        return view('attendances.create', compact('members'));
    }

    public function store(Request $request)
    {

        $member = Member::findOrFail($request->member_id);

        $this->authorize('mark', $member);

        Attendance::create([
            'gym_id' => $member->gym_id,
            'member_id' => $request->member_id,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out
        ]);

        return redirect()->route('attendances.index');
    }

    public function show(Attendance $attendance)
    {
        $this->authorize('view', $attendance);

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $this->authorize('view', $attendance);

        $members = Member::all();

        return view('attendances.edit', compact('attendance','members'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $member = Member::findOrFail($request->member_id);

        $this->authorize('update', $attendance);

        $attendance->update([
            'gym_id' => $member->gym_id,
            'member_id' => $request->member_id,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out
        ]);

        return redirect()->route('attendances.index');
    }

    public function destroy(Attendance $attendance)
    {
        $this->authorize('delete', $attendance);

        $attendance->delete();

        return redirect()->route('attendances.index');
    }
}
