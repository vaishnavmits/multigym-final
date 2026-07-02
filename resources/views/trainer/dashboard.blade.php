<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Overview</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Trainer dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Welcome back, {{ auth()->user()->name }}. You’re managing gym members for {{ auth()->user()->gym_id }}.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Members under your care</p>
                <p class="mt-3 text-4xl font-semibold text-slate-900">{{ $membersCount }}</p>
                <p class="mt-2 text-sm text-slate-500">Track plans, attendance, and progress from one dashboard.</p>
            </div>
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Quick actions</h2>
                <div class="mt-4 space-y-3">
                    <a href="{{ route('members.index') }}" class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-200 hover:bg-blue-50">
                        <span>View members</span>
                        <span class="text-blue-600">→</span>
                    </a>
                    <a href="{{ route('workout-plans.index') }}" class="flex items-center justify-between rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:border-blue-200 hover:bg-blue-50">
                        <span>View workout plans</span>
                        <span class="text-blue-600">→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>