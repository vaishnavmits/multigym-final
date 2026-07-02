<?php

namespace App\Http\Controllers;

use App\Models\WorkoutPlan;
use App\Models\Member;
use App\Models\Trainer;
use Illuminate\Http\Request;

class WorkoutPlanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        try {
            if (in_array($user->role, ['admin', 'super_admin'])) {
                // Admins can see all workout plans
                $workoutPlans = WorkoutPlan::with(['member', 'trainer'])->latest()->get();
            } elseif ($user->role === 'member') {
                // Members can only see their own workout plans
                $member = Member::where('user_id', $user->id)->first();
                
                if (!$member) {
                    return redirect()->route('dashboard')->with('error', 'Member profile not found');
                }
                
                $workoutPlans = WorkoutPlan::with(['member', 'trainer'])
                    ->where('member_id', $member->id)
                    ->latest()
                    ->get();
            } else {
                // Trainers and owners see only their gym's workout plans
                if (!$user->gym_id) {
                    return redirect()->route('dashboard')->with('error', 'Gym information not found');
                }

                $workoutPlans = WorkoutPlan::whereHas('member', function ($query) use ($user) {
                    $query->where('gym_id', $user->gym_id);
                })->with(['member', 'trainer'])->latest()->get();
            }

            return view('workout-plans.index', compact('workoutPlans'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Error loading workout plans: ' . $e->getMessage());
        }
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->role === 'member') {
            return redirect()->route('workout-plans.index')->with('error', 'Members cannot create workout plans');
        }

        try {
            if (in_array($user->role, ['admin', 'super_admin'])) {
                $members = Member::all();
                $trainers = Trainer::all();
            } else {
                if (!$user->gym_id) {
                    return redirect()->route('workout-plans.index')->with('error', 'Gym information not found');
                }
                $members = Member::where('gym_id', $user->gym_id)->get();
                $trainers = Trainer::where('gym_id', $user->gym_id)->get();
            }

            return view('workout-plans.create', compact('members', 'trainers'));
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'member') {
            return redirect()->route('workout-plans.index')->with('error', 'Members cannot create workout plans');
        }

        try {
            $trainer = Trainer::findOrFail($request->trainer_id);
            $member = Member::findOrFail($request->member_id);

            // Validation for non-admins
            if (!in_array($user->role, ['admin', 'super_admin'])) {
                if (!$user->gym_id || $trainer->gym_id !== $user->gym_id || $member->gym_id !== $user->gym_id) {
                    return redirect()->route('workout-plans.index')->with('error', 'You can only create plans for your gym');
                }
            }

            WorkoutPlan::create([
                'member_id' => $request->member_id,
                'trainer_id' => $request->trainer_id,
                'title' => $request->title,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]);

            return redirect()->route('workout-plans.index')->with('success', 'Workout Plan Created Successfully');
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error creating plan: ' . $e->getMessage());
        }
    }

    public function show(string $id)
    {
        $user = auth()->user();

        try {
            $workoutPlan = WorkoutPlan::with(['member', 'trainer'])->findOrFail($id);

            if ($user->role === 'member') {
                $member = Member::where('user_id', $user->id)->first();
                if (!$member || $workoutPlan->member_id !== $member->id) {
                    return redirect()->route('workout-plans.index')->with('error', 'You cannot view this workout plan');
                }
            } elseif (!in_array($user->role, ['admin', 'super_admin'])) {
                if (!$user->gym_id || !$workoutPlan->member || $workoutPlan->member->gym_id !== $user->gym_id) {
                    return redirect()->route('workout-plans.index')->with('error', 'You cannot view this workout plan');
                }
            }

            return view('workout-plans.show', compact('workoutPlan'));
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Workout plan not found');
        }
    }

    public function edit(string $id)
    {
        $user = auth()->user();

        if ($user->role === 'member') {
            return redirect()->route('workout-plans.index')->with('error', 'Members cannot edit workout plans');
        }

        try {
            $workoutPlan = WorkoutPlan::findOrFail($id);

            if (!in_array($user->role, ['admin', 'super_admin'])) {
                if (!$user->gym_id || !$workoutPlan->member || $workoutPlan->member->gym_id !== $user->gym_id) {
                    return redirect()->route('workout-plans.index')->with('error', 'You cannot edit this workout plan');
                }
            }

            if (in_array($user->role, ['admin', 'super_admin'])) {
                $members = Member::all();
                $trainers = Trainer::all();
            } else {
                $members = Member::where('gym_id', $user->gym_id)->get();
                $trainers = Trainer::where('gym_id', $user->gym_id)->get();
            }

            return view('workout-plans.edit', compact('workoutPlan', 'members', 'trainers'));
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, string $id)
    {
        $user = auth()->user();

        if ($user->role === 'member') {
            return redirect()->route('workout-plans.index')->with('error', 'Members cannot edit workout plans');
        }

        try {
            $workoutPlan = WorkoutPlan::findOrFail($id);
            $trainer = Trainer::findOrFail($request->trainer_id);
            $member = Member::findOrFail($request->member_id);

            if (!in_array($user->role, ['admin', 'super_admin'])) {
                if (!$user->gym_id || $trainer->gym_id !== $user->gym_id || $member->gym_id !== $user->gym_id) {
                    return redirect()->route('workout-plans.index')->with('error', 'You can only update plans in your gym');
                }
            }

            $workoutPlan->update([
                'member_id' => $request->member_id,
                'trainer_id' => $request->trainer_id,
                'title' => $request->title,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]);

            return redirect()->route('workout-plans.index')->with('success', 'Workout Plan Updated Successfully');
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error updating plan: ' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        $user = auth()->user();

        if ($user->role === 'member') {
            return redirect()->route('workout-plans.index')->with('error', 'Members cannot delete workout plans');
        }

        try {
            $workoutPlan = WorkoutPlan::findOrFail($id);

            if (!in_array($user->role, ['admin', 'super_admin'])) {
                if (!$user->gym_id || !$workoutPlan->member || $workoutPlan->member->gym_id !== $user->gym_id) {
                    return redirect()->route('workout-plans.index')->with('error', 'You cannot delete this workout plan');
                }
            }

            $workoutPlan->delete();
            return redirect()->route('workout-plans.index')->with('success', 'Workout Plan Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error deleting plan: ' . $e->getMessage());
        }
    }
}
