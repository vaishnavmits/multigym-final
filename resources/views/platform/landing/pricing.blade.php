@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="mx-auto max-w-3xl text-center">
        <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Choose your plan</p>
        <h1 class="mt-4 text-4xl font-semibold text-white sm:text-5xl">Premium plans for every stage of growth.</h1>
        <p class="mt-4 text-base leading-8 text-slate-400">Select a plan that fits your gym size, ambitions and expansion pace while keeping the experience polished from day one.</p>
    </div>

    <div class="mt-14 grid gap-8 lg:grid-cols-3">
        @php
            $plans = [
                ['name'=>'Basic','price'=>'49','description'=>'Essential gym management for smaller studios.','members'=>'250','trainers'=>'5','branches'=>'1','features'=>['Member management','Attendance tracking','Payments','Reports'], 'highlight' => false, 'badge' => 'Starter'],
                ['name'=>'Professional','price'=>'99','description'=>'Growth-ready workflows for fast-moving gyms.','members'=>'1,000','trainers'=>'20','branches'=>'3','features'=>['Everything in Basic','Trainer management','Workout plans','Branch controls','Notifications'], 'highlight' => true, 'badge' => 'Popular'],
                ['name'=>'Enterprise','price'=>'199','description'=>'Scale multiple locations with advanced controls.','members'=>'Unlimited','trainers'=>'Unlimited','branches'=>'Unlimited','features'=>['Everything in Professional','Advanced reporting','Priority support','Dedicated success manager'], 'highlight' => false, 'badge' => 'Enterprise'],
            ];
        @endphp

        @foreach($plans as $plan)
            <div class="pricing-card relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/90 p-8 text-slate-300 shadow-2xl shadow-slate-950/40 {{ $plan['highlight'] ? 'border-cyan-400/40 ring-2 ring-cyan-400/20' : '' }}">
                @if($plan['highlight'])
                    <div class="absolute right-5 top-5 rounded-full bg-cyan-400/10 px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.24em] text-cyan-200">Most popular</div>
                @endif
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">{{ $plan['name'] }}</p>
                        <p class="mt-4 text-4xl font-semibold text-white">${{ $plan['price'] }}<span class="text-base font-medium text-slate-400">/mo</span></p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-900/80 px-3 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-slate-300">{{ $plan['badge'] }}</div>
                </div>

                <p class="mt-6 text-sm leading-7 text-slate-400">{{ $plan['description'] }}</p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-center gap-3 rounded-3xl bg-slate-900/80 px-4 py-4">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-cyan-300">👥</span>
                        <div>
                            <p class="text-sm text-slate-400">Members</p>
                            <p class="font-semibold text-white">{{ $plan['members'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-3xl bg-slate-900/80 px-4 py-4">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-cyan-300">🏋️</span>
                        <div>
                            <p class="text-sm text-slate-400">Trainers</p>
                            <p class="font-semibold text-white">{{ $plan['trainers'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 rounded-3xl bg-slate-900/80 px-4 py-4">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-800 text-cyan-300">🏢</span>
                        <div>
                            <p class="text-sm text-slate-400">Branches</p>
                            <p class="font-semibold text-white">{{ $plan['branches'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 space-y-3">
                    @foreach($plan['features'] as $feature)
                        <p class="flex items-center gap-3 text-sm text-slate-300"><span class="inline-flex h-8 w-8 items-center justify-center rounded-2xl bg-slate-900 text-cyan-300">✓</span>{{ $feature }}</p>
                    @endforeach
                </div>

                <a href="{{ route('platform.register') }}" class="mt-8 inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 transition hover:brightness-105">Start {{ $plan['name'] }}</a>
            </div>
        @endforeach
    </div>

    <section class="mt-16 rounded-[2rem] border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/20 lg:p-10">
        <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-center">
            <div>
                <p class="text-sm uppercase tracking-[0.28em] text-cyan-300">See it in action</p>
                <h2 class="mt-3 text-3xl font-semibold text-white">Watch the dashboards or jump straight into the demo login.</h2>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-slate-400">The public flow stays focused on two choices: screenshot-driven browsing for decision makers, and Demo Login for hands-on exploration.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row lg:flex-col xl:flex-row">
                <a href="{{ route('platform.demo-login') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:text-cyan-200">Demo Login</a>
                <a href="{{ route('platform.register') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-110">Start Free Trial</a>
            </div>
        </div>
    </section>
</div>
@endsection
