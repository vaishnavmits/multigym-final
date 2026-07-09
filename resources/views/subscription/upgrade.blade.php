<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upgrade Plan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white">
    <div class="mx-auto max-w-7xl px-6 py-16">
        <div class="mb-8">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-300">Subscription overview</p>
            <h1 class="mt-3 text-3xl font-semibold">Upgrade your plan</h1>
            <p class="mt-3 max-w-3xl text-slate-400">Your current plan is {{ $plan?->name ?? 'No active plan' }}. Review the available tiers and unlock the features your gym needs.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-6">
                <h2 class="text-xl font-semibold">Current plan</h2>
                <div class="mt-4 space-y-3 text-sm text-slate-400">
                    <div class="flex items-center justify-between"><span>Plan</span><span class="font-semibold text-white">{{ $plan?->name ?? 'No active plan' }}</span></div>
                    <div class="flex items-center justify-between"><span>Status</span><span class="font-semibold text-white">{{ $subscription?->status ?? 'inactive' }}</span></div>
                    <div class="flex items-center justify-between"><span>Members left</span><span class="font-semibold text-white">{{ $accessService->remainingMembers() ?? 'Unlimited' }}</span></div>
                    <div class="flex items-center justify-between"><span>Trainers left</span><span class="font-semibold text-white">{{ $accessService->remainingTrainers() ?? 'Unlimited' }}</span></div>
                    <div class="flex items-center justify-between"><span>Branches left</span><span class="font-semibold text-white">{{ $accessService->remainingBranches() ?? 'Unlimited' }}</span></div>
                </div>
            </div>
            <div class="rounded-3xl border border-cyan-400/20 bg-cyan-500/10 p-6">
                <h2 class="text-xl font-semibold">Benefits of upgrading</h2>
                <ul class="mt-4 space-y-3 text-sm text-slate-300">
                    <li>• Access to reports and analytics</li>
                    <li>• Advanced dashboard and activity logs</li>
                    <li>• Email notifications and WhatsApp receipts</li>
                    <li>• Theme customization and merchandise store</li>
                </ul>
                <a href="{{ route('dashboard') }}" class="mt-6 inline-flex rounded-2xl bg-white px-5 py-3 font-semibold text-slate-950">Continue to dashboard</a>
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach($plans as $planOption)
                <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-6">
                    <h3 class="text-xl font-semibold">{{ $planOption->name }}</h3>
                    <p class="mt-2 text-sm text-slate-400">{{ $planOption->description ?? 'Flexible plan' }}</p>
                    <div class="mt-5 text-3xl font-semibold text-white">₹{{ number_format($planOption->price, 0) }}</div>
                    <p class="mt-2 text-sm text-slate-400">per month</p>
                    <ul class="mt-5 space-y-2 text-sm text-slate-300">
                        <li>• {{ $planOption->member_limit ? 'Up to '.$planOption->member_limit.' members' : 'Unlimited members' }}</li>
                        <li>• {{ $planOption->trainer_limit ? 'Up to '.$planOption->trainer_limit.' trainers' : 'Unlimited trainers' }}</li>
                        <li>• {{ $planOption->branch_limit ? 'Up to '.$planOption->branch_limit.' branches' : 'Unlimited branches' }}</li>
                    </ul>
                    <a href="{{ route('dashboard') }}" class="mt-6 inline-flex rounded-2xl border border-white/10 px-4 py-2 text-sm font-semibold text-white">Choose plan</a>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
