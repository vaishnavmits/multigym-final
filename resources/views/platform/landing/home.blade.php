@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
    <section class="grid gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:items-center">
        <div class="space-y-8">
            <div class="inline-flex items-center gap-3 rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-2 text-sm font-medium text-cyan-200 backdrop-blur">
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-cyan-400"></span>
                Premium SaaS for modern fitness operations
            </div>
            <div class="space-y-5">
                <h1 class="max-w-3xl text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Run your gym smarter with a <span class="text-gradient">beautiful command center</span>.
                </h1>
                <p class="max-w-2xl text-lg leading-8 text-slate-300">Manage memberships, coaching, attendance, revenue and growth from one polished platform built for ambitious fitness brands.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('platform.register') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-8 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-110">Start Free Trial</a>
                <a href="{{ route('platform.demo-login') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-8 py-4 text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:text-cyan-200">Demo Login</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="metric-card rounded-3xl p-5 shadow-xl shadow-slate-950/30">
                    <p class="text-3xl font-semibold text-white">2x</p>
                    <p class="mt-2 text-sm text-slate-400">Faster onboarding</p>
                </div>
                <div class="metric-card rounded-3xl p-5 shadow-xl shadow-slate-950/30">
                    <p class="text-3xl font-semibold text-white">99.9%</p>
                    <p class="mt-2 text-sm text-slate-400">Platform uptime</p>
                </div>
                <div class="metric-card rounded-3xl p-5 shadow-xl shadow-slate-950/30">
                    <p class="text-3xl font-semibold text-white">50+</p>
                    <p class="mt-2 text-sm text-slate-400">Operational features</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -left-6 -top-6 h-40 w-40 rounded-full bg-cyan-500/20 blur-3xl"></div>
            <div class="absolute -bottom-8 -right-6 h-48 w-48 rounded-full bg-sky-500/20 blur-3xl"></div>
            <div class="dashboard-surface panel-glow relative overflow-hidden rounded-[2rem] p-5 shadow-2xl shadow-slate-950/40">
                <div class="flex items-center justify-between rounded-[1.4rem] border border-white/10 bg-slate-900/80 px-5 py-4">
                    <div>
                        <p class="text-xs uppercase tracking-[0.28em] text-slate-500">MultiGym Pro</p>
                        <p class="mt-1 text-base font-semibold text-white">Operations dashboard</p>
                    </div>
                    <div class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.25em] text-cyan-200">Live preview</div>
                </div>
                <div class="mt-5 space-y-5">
                    <div class="rounded-[1.5rem] border border-white/10 bg-gradient-to-br from-slate-900 to-slate-950 p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-400">Monthly revenue</p>
                                <p class="mt-2 text-3xl font-semibold text-white">$18.4K</p>
                            </div>
                            <span class="rounded-full bg-emerald-500/10 px-3 py-2 text-sm text-emerald-300">+12%</span>
                        </div>
                        <div class="mt-5 h-28 rounded-[1.2rem] bg-[linear-gradient(135deg,_rgba(34,211,238,0.25),_rgba(125,211,252,0.08))]"></div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-[1.2rem] border border-white/10 bg-slate-900/80 p-4">
                            <p class="text-sm text-slate-400">Active members</p>
                            <p class="mt-3 text-2xl font-semibold text-white">1,258</p>
                        </div>
                        <div class="rounded-[1.2rem] border border-white/10 bg-slate-900/80 p-4">
                            <p class="text-sm text-slate-400">New bookings</p>
                            <p class="mt-3 text-2xl font-semibold text-white">342</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-20 rounded-[2rem] border border-white/10 bg-white/5 p-8 shadow-2xl shadow-slate-950/20 backdrop-blur-xl lg:p-10">
        <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr]">
            <div class="space-y-3">
                <p class="text-base font-semibold text-cyan-300">Trusted by ambitious fitness teams</p>
                <h2 class="text-3xl font-semibold text-white">A premium experience for studios, franchises and fast-growing gym operators.</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach(['EliteFit', 'PulseGym', 'CoreWorks', 'LiftLab'] as $brand)
                    <div class="rounded-[1.3rem] border border-white/10 bg-slate-900/80 p-5 text-slate-300">
                        <p class="text-sm font-semibold text-white">{{ $brand }}</p>
                        <p class="mt-2 text-sm text-slate-400">Modern operations, smoother member journeys and better visibility.</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mt-20 grid gap-6 lg:grid-cols-3">
        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-8 shadow-xl shadow-slate-950/20">
            <div class="inline-flex rounded-2xl bg-cyan-400/10 p-3 text-cyan-300">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13l9-9 9 9"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 12v7h14v-7"/></svg>
            </div>
            <h3 class="mt-5 text-2xl font-semibold text-white">Intelligent insights</h3>
            <p class="mt-3 text-sm leading-7 text-slate-400">Track revenue, retention and attendance with elegant reports and a clear overview.</p>
        </div>
        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-8 shadow-xl shadow-slate-950/20">
            <div class="inline-flex rounded-2xl bg-cyan-400/10 p-3 text-cyan-300">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </div>
            <h3 class="mt-5 text-2xl font-semibold text-white">Effortless workflows</h3>
            <p class="mt-3 text-sm leading-7 text-slate-400">Move from check-ins to plans and payments without losing momentum or clarity.</p>
        </div>
        <div class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-8 shadow-xl shadow-slate-950/20">
            <div class="inline-flex rounded-2xl bg-cyan-400/10 p-3 text-cyan-300">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 11a3 3 0 100-6 3 3 0 000 6z"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0114 0"/></svg>
            </div>
            <h3 class="mt-5 text-2xl font-semibold text-white">Secure access</h3>
            <p class="mt-3 text-sm leading-7 text-slate-400">Protect your team with role-aware controls and tenant-safe operations built in.</p>
        </div>
    </section>

    <section class="mt-20 rounded-[2rem] border border-white/10 bg-slate-950/70 p-8 shadow-2xl shadow-slate-950/20 lg:p-10">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.28em] text-cyan-300">What operators say</p>
                <h2 class="mt-3 text-3xl font-semibold text-white">Teams love the clarity and speed of the experience.</h2>
            </div>
            <a href="{{ route('platform.register') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:border-cyan-400/50">Start your trial</a>
        </div>
        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            @foreach([
                ['name'=>'Tara M.','role'=>'Owner, PulseGym','quote'=>'The new dashboard gave us a clear view of every branch from day one.'],
                ['name'=>'Mina C.','role'=>'Operations Lead, CoreWorks','quote'=>'It feels polished, fast and genuinely easier to manage than anything else we tried.'],
                ['name'=>'Darren P.','role'=>'Head Coach, EliteFit','quote'=>'Our team adopted it instantly because the experience is so intuitive.'],
            ] as $testimonial)
                <div class="rounded-[1.5rem] border border-white/10 bg-slate-900/80 p-6">
                    <p class="text-sm leading-7 text-slate-300">“{{ $testimonial['quote'] }}”</p>
                    <div class="mt-5">
                        <p class="font-semibold text-white">{{ $testimonial['name'] }}</p>
                        <p class="text-sm text-slate-400">{{ $testimonial['role'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection
