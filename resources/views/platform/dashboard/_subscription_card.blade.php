<div class="dashboard-surface rounded-[1.6rem] border border-white/10 p-6 shadow-2xl shadow-slate-950/20">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-semibold text-white">Current plan</p>
            <p class="mt-1 text-sm text-slate-400">Subscription overview</p>
        </div>
        <div class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-cyan-200">Active</div>
    </div>

    @if($subscription)
        <div class="mt-5 space-y-3 text-sm">
            <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4">
                <p class="text-slate-400">Plan</p>
                <p class="mt-1 text-lg font-semibold text-white">{{ $subscription->plan?->name ?? 'Basic Trial' }}</p>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4">
                    <p class="text-slate-400">Status</p>
                    <p class="mt-1 font-semibold text-white">{{ ucfirst($subscription->status) }}</p>
                </div>
                <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4">
                    <p class="text-slate-400">Trial remaining</p>
                    <p class="mt-1 font-semibold text-white">{{ $subscription && $subscription->ends_at ? now()->diffInDays($subscription->ends_at, false) : '—' }} days</p>
                </div>
            </div>
            <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4">
                <p class="text-slate-400">Billing window</p>
                <p class="mt-1 text-white">{{ optional($subscription->starts_at)->toDateString() ?? '—' }} → {{ optional($subscription->ends_at)->toDateString() ?? '—' }}</p>
            </div>
            <div class="mt-4 flex flex-wrap gap-3">
                <button class="rounded-full bg-white/5 px-4 py-2 text-sm text-white transition hover:bg-white/10">Upgrade plan</button>
                <button class="rounded-full border border-white/10 px-4 py-2 text-sm text-white transition hover:border-cyan-400/40">Manage</button>
            </div>
        </div>
    @else
        <div class="mt-5 rounded-[1.1rem] border border-dashed border-white/10 bg-slate-900/60 p-5 text-sm text-slate-400">
            <p>No active subscription found. Start your trial or choose a plan to unlock the full experience.</p>
            <div class="mt-4">
                <a href="{{ route('platform.register') }}" class="inline-flex rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-4 py-2 text-sm font-semibold text-slate-950">Start Trial</a>
            </div>
        </div>
    @endif
</div>
