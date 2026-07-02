<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Workout Plans</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Workout plans</h1>
                <p class="mt-2 text-sm text-slate-500">
                    @if(auth()->user()->role === 'member')
                        Your personal training programs assigned by your trainer.
                    @else
                        Organize training programs for members and coaches in a clear workspace.
                    @endif
                </p>
            </div>
            @if(auth()->user()->role !== 'member')
                <a href="{{ route('workout-plans.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                    <svg class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                    Create Workout Plan
                </a>
            @endif
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @if(session('success'))
                <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    {{ session('error') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200">
                @if($workoutPlans->count() > 0)
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">ID</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Member</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Trainer</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Title</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($workoutPlans as $plan)
                                <tr class="transition hover:bg-slate-50">
                                    <td class="px-4 py-3 text-sm text-slate-700">#{{ $plan->id }}</td>
                                    <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $plan->member?->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $plan->trainer?->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-sm text-slate-700">{{ $plan->title }}</td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('workout-plans.show',$plan->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-blue-200 hover:text-blue-600">View</a>
                                            @if(auth()->user()->role !== 'member')
                                                <a href="{{ route('workout-plans.edit',$plan->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-emerald-200 hover:text-emerald-600">Edit</a>
                                                <form action="{{ route('workout-plans.destroy',$plan->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" onclick="return confirm('Delete Plan?')" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-rose-600 transition hover:bg-rose-100">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center">
                        <p class="text-sm text-slate-500">
                            @if(auth()->user()->role === 'member')
                                No workout plans assigned to you yet. Your trainer will create plans for you.
                            @else
                                No workout plans found.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>