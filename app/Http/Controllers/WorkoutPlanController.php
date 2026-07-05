<?php

namespace App\Http\Controllers;

use App\Models\WorkoutPlan;
use App\Models\Member;
use App\Models\Trainer;
use Illuminate\Http\Request;

class WorkoutPlanController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(\App\Models\WorkoutPlan::class, 'workout_plan');
    }
    public function index()
    {
        $this->authorize('viewAny', \App\Models\WorkoutPlan::class);

        $user = auth()->user();

        try {
            if ($user->isPlatformAdmin()) {
                $workoutPlans = WorkoutPlan::with(['member', 'trainer'])->latest()->get();
            } elseif ($user->hasPermission(\App\Enums\Permission::WORKOUTS_VIEW->value) && $user->role === 'member') {
                $member = Member::where('user_id', $user->id)->first();

                if (!$member) {
                    return redirect()->route('dashboard')->with('error', 'Member profile not found');
                }

                $workoutPlans = WorkoutPlan::with(['member', 'trainer'])
                    ->where('member_id', $member->id)
                    ->latest()
                    ->get();
            } else {
                $workoutPlans = WorkoutPlan::with(['member', 'trainer'])->latest()->get();
            }

            return view('workout-plans.index', compact('workoutPlans'));
        } catch (\Exception $e) {
            return redirect()->route('dashboard')->with('error', 'Error loading workout plans: ' . $e->getMessage());
        }
    }

    public function create()
    {
        $this->authorize('create', \App\Models\WorkoutPlan::class);

        try {
            $members = Member::all();
            $trainers = Trainer::all();

            return view('workout-plans.create', compact('members', 'trainers'));
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $this->authorize('create', \App\Models\WorkoutPlan::class);

        try {
            $trainer = Trainer::findOrFail($request->trainer_id);
            $member = Member::findOrFail($request->member_id);

            WorkoutPlan::create([
                'gym_id' => $member->gym_id,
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
        try {
            $workoutPlan = WorkoutPlan::with(['member', 'trainer'])->findOrFail($id);

            $this->authorize('view', $workoutPlan);

            return view('workout-plans.show', compact('workoutPlan'));
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Workout plan not found');
        }
    }

    public function edit($id)
    {
        try {
            $workoutPlan = WorkoutPlan::findOrFail($id);

            $this->authorize('update', $workoutPlan);

            $members = Member::all();
            $trainers = Trainer::all();

            return view('workout-plans.edit', compact('workoutPlan', 'members', 'trainers'));
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $workoutPlan = WorkoutPlan::findOrFail($id);

            $this->authorize('update', $workoutPlan);

            $trainer = Trainer::findOrFail($request->trainer_id);
            $member = Member::findOrFail($request->member_id);

            $workoutPlan->update([
                'gym_id' => $member->gym_id,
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
        try {
            $workoutPlan = WorkoutPlan::findOrFail($id);

            $this->authorize('delete', $workoutPlan);

            $workoutPlan->delete();
            return redirect()->route('workout-plans.index')->with('success', 'Workout Plan Deleted Successfully');
        } catch (\Exception $e) {
            return redirect()->route('workout-plans.index')->with('error', 'Error deleting plan: ' . $e->getMessage());
        }
    }
}
