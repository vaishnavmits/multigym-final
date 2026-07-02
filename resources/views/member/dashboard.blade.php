<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Overview</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Member dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Welcome back, {{ auth()->user()->name }}. Your home gym is {{ auth()->user()->gym?->name }}.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Your fitness hub</h2>
                <p class="mt-2 text-sm text-slate-500">Access your membership details, payment history, and training progress in one place.</p>
                <div class="mt-4 space-y-2">
                    <a href="{{ route('workout-plans.index') }}" class="inline-block rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition">
                        📋 View My Workout Plans
                    </a>
                </div>
            </div>
            <div class="rounded-[24px] border border-slate-200/70 bg-gradient-to-br from-blue-600 to-indigo-700 p-6 text-white shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-blue-100">Membership</p>
                <h3 class="mt-3 text-2xl font-semibold">{{ auth()->user()->gym?->name ?? 'Gym profile' }}</h3>
                <p class="mt-2 text-sm text-blue-100">Keep moving forward with your plan and trainer updates.</p>
            </div>
        </div>
    </div>
</x-app-layout>