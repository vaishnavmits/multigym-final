@extends('platform.admin.layout')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Subscription plans</p>
            <h1 class="mt-2 text-3xl font-semibold text-white">Plans</h1>
        </div>
        <a href="{{ route('platform.plans.create') }}" class="rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-4 py-2 text-sm font-semibold text-slate-950">Create plan</a>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        @foreach($plans as $plan)
            <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-white">{{ $plan->name }}</h2>
                        <p class="mt-1 text-sm text-slate-400">{{ $plan->billing_interval }} {{ $plan->interval_unit }} billing cycle</p>
                    </div>
                    <div class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-sm font-semibold text-cyan-100">${{ number_format($plan->price, 2) }}</div>
                </div>
                <div class="mt-4 grid gap-2 text-sm text-slate-300">
                    <div>Gym limit: {{ $plan->gym_limit ?? 'Unlimited' }}</div>
                    <div>Member limit: {{ $plan->member_limit ?? 'Unlimited' }}</div>
                    <div>Trainer limit: {{ $plan->trainer_limit ?? 'Unlimited' }}</div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('platform.plans.edit', $plan) }}" class="rounded-full border border-white/10 px-3 py-1 text-xs text-slate-300 hover:bg-slate-800">Edit</a>
                    <form method="POST" action="{{ route('platform.plans.destroy', $plan) }}" onsubmit="return confirm('Delete this plan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full border border-rose-500/20 px-3 py-1 text-xs text-rose-200 hover:bg-rose-500/10">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
