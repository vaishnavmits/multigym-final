@php
    $subscription = \App\Models\Subscription::where('gym_id', $gym->id)->latest()->first();
@endphp

<div class="rounded-[1.35rem] border border-white/10 bg-slate-900/80 p-5 shadow-lg shadow-slate-950/20">
    <div class="flex items-start justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400/25 to-sky-500/20 text-lg font-semibold text-cyan-200">{{ strtoupper(substr($gym->name, 0, 1)) }}</div>
            <div>
                <p class="text-sm font-semibold text-white">{{ $gym->name }}</p>
                <p class="mt-1 text-xs text-slate-400">{{ $gym->status ? 'Active' : 'Inactive' }}</p>
            </div>
        </div>
        <div class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-cyan-200">{{ $subscription?->plan?->name ?? 'Trial' }}</div>
    </div>

    <div class="mt-4 grid gap-3 sm:grid-cols-3">
        <div class="rounded-[1rem] border border-white/10 bg-slate-950/60 p-3 text-sm">
            <p class="text-slate-400">Members</p>
            <p class="mt-1 font-semibold text-white">{{ $gym->members_count ?? $gym->members()->count() }}</p>
        </div>
        <div class="rounded-[1rem] border border-white/10 bg-slate-950/60 p-3 text-sm">
            <p class="text-slate-400">Trainers</p>
            <p class="mt-1 font-semibold text-white">{{ $gym->trainers_count ?? $gym->trainers()->count() }}</p>
        </div>
        <div class="rounded-[1rem] border border-white/10 bg-slate-950/60 p-3 text-sm">
            <p class="text-slate-400">Trial</p>
            <p class="mt-1 font-semibold text-white">{{ $subscription && $subscription->ends_at ? now()->diffInDays($subscription->ends_at, false) : '—' }}d</p>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-slate-400">
            <div>Plan: <span class="font-medium text-white">{{ $subscription?->plan?->name ?? 'Trial' }}</span></div>
            <div>Status: <span class="font-medium text-white">{{ $gym->status ? 'Healthy' : 'Needs attention' }}</span></div>
        </div>

        <form method="POST" action="{{ route('platform.gyms.launch', $gym) }}">
            @csrf
            <button type="submit" class="rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-4 py-2 text-sm font-semibold text-slate-950">Launch Gym</button>
        </form>
    </div>
</div>
