@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-10 lg:px-8 lg:py-12">
    <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.28em] text-cyan-300">Platform portal</p>
            <h1 class="mt-2 text-3xl font-semibold text-white">Welcome back to your command center.</h1>
            <p class="mt-2 text-sm text-slate-400">Manage your subscriptions, gyms and growth levers from a premium workspace.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('platform.register') }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-white transition hover:border-cyan-400/40">Create New Gym</a>
            <a href="{{ route('platform.demo-login') }}" class="rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-4 py-2 text-sm font-semibold text-slate-950">Demo Login</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="space-y-6">
            @include('platform.dashboard._subscription_card', ['subscription' => $subscription])

            <div class="dashboard-surface rounded-[1.6rem] border border-white/10 p-6 shadow-2xl shadow-slate-950/20">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-white">Quick actions</h3>
                        <p class="mt-1 text-sm text-slate-400">Jump into the most common next steps.</p>
                    </div>
                </div>
                <div class="mt-5 grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('platform.register') }}" class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300 transition hover:border-cyan-400/40 hover:text-white">➕ Create a new gym</a>
                    <a href="{{ route('platform.demo-login') }}" class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300 transition hover:border-cyan-400/40 hover:text-white">▶️ Demo Login</a>
                </div>
            </div>
        </div>

        <div class="dashboard-surface rounded-[1.6rem] border border-white/10 p-6 shadow-2xl shadow-slate-950/20">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-white">My Gyms</h2>
                    <p class="mt-1 text-sm text-slate-400">All gyms associated with your account.</p>
                </div>
                <div class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-cyan-200">{{ $gyms->count() }} active</div>
            </div>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                @forelse($gyms as $gym)
                    @include('platform.dashboard._gym_card', ['gym' => $gym])
                @empty
                    <div class="rounded-[1.2rem] border border-dashed border-white/10 bg-slate-900/60 p-6 text-center">
                        <p class="text-slate-400">No gyms found. Create a new gym to get started.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="dashboard-surface rounded-[1.6rem] border border-white/10 p-6 shadow-xl shadow-slate-950/20">
            <h3 class="text-sm font-semibold text-white">Recent activity</h3>
            <p class="mt-2 text-sm text-slate-400">A snapshot of your latest gym activity.</p>
            <div class="mt-5 space-y-3 text-sm text-slate-300">
                <div class="rounded-[1rem] border border-white/10 bg-slate-900/60 p-4">• New member check-ins were recorded today.</div>
                <div class="rounded-[1rem] border border-white/10 bg-slate-900/60 p-4">• A trainer schedule update is ready to review.</div>
                <div class="rounded-[1rem] border border-white/10 bg-slate-900/60 p-4">• Your trial plan remains active for the next 7 days.</div>
            </div>
        </div>
        <div class="dashboard-surface rounded-[1.6rem] border border-white/10 p-6 shadow-xl shadow-slate-950/20">
            <h3 class="text-sm font-semibold text-white">Support & announcements</h3>
            <p class="mt-2 text-sm text-slate-400">Stay informed with platform updates and support access.</p>
            <div class="mt-5 space-y-3 text-sm">
                <div class="rounded-[1rem] border border-cyan-400/20 bg-cyan-400/10 p-4 text-cyan-200">New onboarding templates are now available for faster launches.</div>
                <div class="rounded-[1rem] border border-white/10 bg-slate-900/60 p-4 text-slate-300">Support team is online 24/7 for your workspace questions.</div>
            </div>
        </div>
    </div>
</div>
@endsection
