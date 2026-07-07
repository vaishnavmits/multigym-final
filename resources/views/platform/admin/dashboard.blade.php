@extends('platform.admin.layout')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Platform overview</p>
            <h1 class="mt-2 text-3xl font-semibold text-white">SaaS command center</h1>
            <p class="mt-2 text-sm text-slate-400">Monitor your gyms, subscriptions, and growth from a single premium dashboard.</p>
        </div>
        <div class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-2 text-sm font-medium text-cyan-100">Live platform operations</div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @php($stats = [
            ['label' => 'Active Users', 'value' => $activeUsers, 'accent' => 'cyan'],
            ['label' => 'Registered Gyms', 'value' => $registeredGyms, 'accent' => 'blue'],
            ['label' => 'Trial Gyms', 'value' => $trialGyms, 'accent' => 'indigo'],
            ['label' => 'Paid Gyms', 'value' => $paidGyms, 'accent' => 'emerald'],
            ['label' => 'Expired Gyms', 'value' => $expiredGyms, 'accent' => 'rose'],
            ['label' => 'Active Plans', 'value' => $activePlans, 'accent' => 'violet'],
        ])
        @foreach($stats as $stat)
            <div class="rounded-[1.3rem] border border-white/10 bg-slate-900/80 p-5 shadow-lg shadow-slate-950/20">
                <div class="text-sm text-slate-400">{{ $stat['label'] }}</div>
                <div class="mt-3 text-3xl font-semibold text-white">{{ $stat['value'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Gym registrations</h2>
                <span class="text-sm text-slate-400">Growth overview</span>
            </div>
            <div class="mt-6 h-52 rounded-[1rem] border border-dashed border-white/10 bg-slate-950/60 p-6 text-sm text-slate-400">Chart placeholder for registration trends.</div>
        </div>
        <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Monthly active users</h2>
                <span class="text-sm text-slate-400">Retention</span>
            </div>
            <div class="mt-6 h-52 rounded-[1rem] border border-dashed border-white/10 bg-slate-950/60 p-6 text-sm text-slate-400">Chart placeholder for monthly active users.</div>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_1fr]">
        <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Latest registered gyms</h2>
                <a href="{{ route('platform.gyms') }}" class="text-sm text-cyan-300">View all</a>
            </div>
            <div class="mt-5 space-y-3">
                @foreach($latestGyms as $gym)
                    <div class="rounded-[1rem] border border-white/10 bg-slate-950/60 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-medium text-white">{{ $gym->name }}</div>
                                <div class="text-sm text-slate-400">{{ $gym->email }}</div>
                            </div>
                            <span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-100">{{ $gym->status ? 'Active' : 'Suspended' }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Trial expiry list</h2>
                <span class="text-sm text-slate-400">Upcoming renewals</span>
            </div>
            <div class="mt-5 space-y-3">
                @foreach($trialExpiries as $subscription)
                    <div class="rounded-[1rem] border border-white/10 bg-slate-950/60 p-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="font-medium text-white">{{ $subscription->gym->name ?? 'Gym' }}</div>
                                <div class="text-sm text-slate-400">Expires {{ $subscription->ends_at?->format('M d, Y') }}</div>
                            </div>
                            <span class="rounded-full border border-amber-400/20 bg-amber-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-amber-100">{{ $subscription->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-semibold text-white">Recent platform activities</h2>
            <span class="text-sm text-slate-400">Operational feed</span>
        </div>
        <div class="mt-5 space-y-3">
            @foreach($recentActivities as $activity)
                <div class="rounded-[1rem] border border-white/10 bg-slate-950/60 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="font-medium text-white">{{ $activity['title'] }}</div>
                            <div class="text-sm text-slate-400">{{ $activity['description'] }}</div>
                        </div>
                        <div class="text-sm text-slate-500">{{ $activity['created_at']->diffForHumans() }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
