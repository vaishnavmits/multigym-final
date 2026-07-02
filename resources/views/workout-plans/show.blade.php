<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Workout plans / Details</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Workout plan details</h1>
            <p class="mt-2 text-sm text-slate-500">Inspect the full plan details for this training program.</p>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">ID</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $workoutPlan->id }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Member</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $workoutPlan->member?->name ?? 'N/A' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Trainer</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $workoutPlan->trainer?->name ?? 'N/A' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Title</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $workoutPlan->title }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Start date</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $workoutPlan->start_date }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">End date</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $workoutPlan->end_date }}</p>
                </div>
            </div>
            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-500">Description</p>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $workoutPlan->description }}</p>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('workout-plans.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Back</a>
                @if(auth()->user()->role !== 'member')
                    <a href="{{ route('workout-plans.edit', $workoutPlan->id) }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-emerald-600 transition hover:border-emerald-300 hover:bg-emerald-50">Edit</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>