@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-10 shadow-2xl shadow-slate-950/40">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl space-y-4">
                <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Live preview</p>
                <h1 class="text-4xl font-semibold text-white sm:text-5xl">Explore the MultiGym platform from a ready-made demo account.</h1>
                <p class="text-base leading-8 text-slate-400">Use the demo owner view to inspect onboarding, dashboard summaries, memberships, and gym management flows without setting up a new tenant.</p>
            </div>
            <a href="{{ route('platform.demo-login') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-8 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Demo Login</a>
            <a href="{{ route('platform.register') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-8 py-4 text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:text-cyan-200">Start Free Trial</a>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            <div class="rounded-[1.75rem] border border-white/10 bg-slate-900/80 p-6">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Owner portal</p>
                <h2 class="mt-4 text-xl font-semibold text-white">Watch the owner workspace</h2>
                <p class="mt-3 text-sm leading-7 text-slate-400">Preview the same owner dashboard experience that your new gym customers will use after onboarding.</p>
            </div>
            <div class="rounded-[1.75rem] border border-white/10 bg-slate-900/80 p-6">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Operations</p>
                <h2 class="mt-4 text-xl font-semibold text-white">Track members and trainers</h2>
                <p class="mt-3 text-sm leading-7 text-slate-400">See how attendance, memberships, and team activities appear in a modern fitness workspace.</p>
            </div>
            <div class="rounded-[1.75rem] border border-white/10 bg-slate-900/80 p-6">
                <p class="text-sm uppercase tracking-[0.24em] text-slate-500">Subscription flow</p>
                <h2 class="mt-4 text-xl font-semibold text-white">Try the onboarding journey</h2>
                <p class="mt-3 text-sm leading-7 text-slate-400">Use Demo Login to enter the live sample workspace for the owner, trainer, or member experience.</p>
            </div>
        </div>
    </div>
</div>
@endsection
