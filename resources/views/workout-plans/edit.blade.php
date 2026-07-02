<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Workout Plans / Edit</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit workout plan</h1>
            <p class="mt-2 text-sm text-slate-500">Adjust the plan details without changing the underlying data flow.</p>
        </div>

        <form action="{{ route('workout-plans.update',$workoutPlan->id) }}" method="POST" class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Member</label>
                    <select name="member_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ $workoutPlan->member_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Trainer</label>
                    <select name="trainer_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        @foreach($trainers as $trainer)
                            <option value="{{ $trainer->id }}" {{ $workoutPlan->trainer_id == $trainer->id ? 'selected' : '' }}>{{ $trainer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Title</label>
                    <input type="text" name="title" value="{{ $workoutPlan->title }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Description</label>
                    <textarea name="description" rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">{{ $workoutPlan->description }}</textarea>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Start Date</label>
                    <input type="date" name="start_date" value="{{ $workoutPlan->start_date }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">End Date</label>
                    <input type="date" name="end_date" value="{{ $workoutPlan->end_date }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Update Workout Plan</button>
                <a href="{{ route('workout-plans.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>