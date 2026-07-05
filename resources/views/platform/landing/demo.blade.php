@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
        <div class="space-y-6">
            <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">See the SaaS experience</p>
            <h1 class="text-4xl font-semibold text-white sm:text-5xl">Explore the platform from a polished read-only demo.</h1>
            <p class="text-base leading-8 text-slate-400">Preview the owner, trainer and member workflows with a professional experience designed for gym decision-makers and operators.</p>
            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('platform.demo-login') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-8 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20">Launch Demo</a>
                <a href="{{ route('platform.register') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-8 py-4 text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:text-cyan-200">Register Gym</a>
            </div>
        </div>
        <div class="space-y-6">
            <div class="dashboard-surface rounded-[2rem] border border-white/10 p-6 shadow-2xl shadow-slate-950/40">
                <div class="text-sm uppercase tracking-[0.28em] text-slate-500">Dashboard preview</div>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-[1.35rem] border border-white/10 bg-slate-900/80 p-5">
                        <p class="text-xs uppercase tracking-[0.32em] text-slate-500">Owner</p>
                        <p class="mt-4 text-xl font-semibold text-white">Gym overview</p>
                    </div>
                    <div class="rounded-[1.35rem] border border-white/10 bg-slate-900/80 p-5">
                        <p class="text-xs uppercase tracking-[0.32em] text-slate-500">Trainer</p>
                        <p class="mt-4 text-xl font-semibold text-white">Schedule tasks</p>
                    </div>
                    <div class="rounded-[1.35rem] border border-white/10 bg-slate-900/80 p-5">
                        <p class="text-xs uppercase tracking-[0.32em] text-slate-500">Member</p>
                        <p class="mt-4 text-xl font-semibold text-white">Workout plans</p>
                    </div>
                    <div class="rounded-[1.35rem] border border-white/10 bg-slate-900/80 p-5">
                        <p class="text-xs uppercase tracking-[0.32em] text-slate-500">Reports</p>
                        <p class="mt-4 text-xl font-semibold text-white">Revenue & metrics</p>
                    </div>
                </div>
            </div>
            <div class="rounded-[2rem] border border-cyan-400/20 bg-cyan-400/10 p-6 shadow-lg shadow-cyan-500/10">
                <h2 class="text-xl font-semibold text-white">Read-only demo mode</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">Explore the product without making changes. Perfect for prospective gym owners, operators and leadership teams.</p>
            </div>
        </div>
    </div>

    <section id="demo-previews" class="mt-20 space-y-6">
        <div class="dashboard-surface rounded-[2rem] border border-white/10 p-8 shadow-2xl shadow-slate-950/40">
            <h2 class="text-2xl font-semibold text-white">Owner dashboard preview</h2>
            <p class="mt-3 text-slate-400">A high-level control center for performance, teams, revenue and daily operations.</p>
        </div>
        <div class="dashboard-surface rounded-[2rem] border border-white/10 p-8 shadow-2xl shadow-slate-950/40">
            <h2 class="text-2xl font-semibold text-white">Trainer dashboard preview</h2>
            <p class="mt-3 text-slate-400">A focused workspace for schedules, assigned plans and member interactions.</p>
        </div>
        <div class="dashboard-surface rounded-[2rem] border border-white/10 p-8 shadow-2xl shadow-slate-950/40">
            <h2 class="text-2xl font-semibold text-white">Member dashboard preview</h2>
            <p class="mt-3 text-slate-400">Simple, motivating access to workouts, attendance and membership details.</p>
        </div>
    </section>
</div>
@endsection
