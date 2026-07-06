@extends('platform.layout')

@section('content')
@php
    $screenshots = [
        [
            'key' => 'owner',
            'title' => 'Owner dashboard preview',
            'summary' => 'A command center for revenue, gym performance, team actions and subscription status.',
            'features' => ['Revenue overview', 'Gym management', 'Team actions'],
            'image' => asset('images/demo/owner-dashboard.png'),
            'accent' => 'from-cyan-400/25 via-sky-500/15 to-blue-600/20',
        ],
        [
            'key' => 'trainer',
            'title' => 'Trainer dashboard preview',
            'summary' => 'Focused tools for coaching tasks, member progress and day-to-day delivery.',
            'features' => ['Member lists', 'Workout plans', 'Attendance support'],
            'image' => asset('images/demo/trainer-dashboard.png'),
            'accent' => 'from-sky-400/25 via-cyan-400/15 to-teal-500/20',
        ],
        [
            'key' => 'member',
            'title' => 'Member dashboard preview',
            'summary' => 'A clean member hub for workouts, membership details and trainer updates.',
            'features' => ['Workout access', 'Membership profile', 'Progress focus'],
            'image' => asset('images/demo/member-dashboard.png'),
            'accent' => 'from-blue-400/25 via-sky-500/15 to-cyan-500/20',
        ],
    ];
@endphp

<div x-data="{ active: 0, count: {{ count($screenshots) }} }" class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
    <section class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-start">
        <div class="space-y-8">
            <div class="inline-flex items-center gap-3 rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-2 text-sm font-medium text-cyan-200 backdrop-blur">
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-cyan-400"></span>
                Screenshot-only product tour
            </div>
            <div class="space-y-5">
                <h1 class="max-w-3xl text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                    Watch the owner, trainer and member dashboards with real screenshots.
                </h1>
                <p class="max-w-2xl text-lg leading-8 text-slate-300">The public demo now starts with screenshots only. When you want the interactive sample gym, Demo Login is one click away.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('platform.demo-login') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-8 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-110">Demo Login</a>
                <a href="{{ route('platform.register') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-8 py-4 text-sm font-semibold text-white transition hover:border-cyan-400/50 hover:text-cyan-200">Start Free Trial</a>
            </div>
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl shadow-slate-950/20">
                    <p class="text-3xl font-semibold text-white">3</p>
                    <p class="mt-2 text-sm text-slate-400">Role-based dashboards</p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl shadow-slate-950/20">
                    <p class="text-3xl font-semibold text-white">Lazy</p>
                    <p class="mt-2 text-sm text-slate-400">Loaded screenshots</p>
                </div>
                <div class="rounded-3xl border border-white/10 bg-white/5 p-5 shadow-xl shadow-slate-950/20">
                    <p class="text-3xl font-semibold text-white">Mobile</p>
                    <p class="mt-2 text-sm text-slate-400">Responsive layout</p>
                </div>
            </div>
        </div>

        <div id="demo-gallery" class="rounded-[2rem] border border-white/10 bg-slate-950/70 p-4 shadow-2xl shadow-slate-950/40 sm:p-5">
            <div class="flex flex-col gap-4 border-b border-white/10 p-3 sm:p-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.28em] text-slate-500">Preview switcher</p>
                    <h2 class="mt-2 text-xl font-semibold text-white">Use tabs or arrows to browse the dashboards.</h2>
                </div>
                <div class="flex items-center gap-2 self-start lg:self-auto">
                    <button type="button" @click="active = (active + count - 1) % count" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-200 transition hover:border-cyan-400/40 hover:text-white" aria-label="Previous dashboard">
                        <span aria-hidden="true">←</span>
                    </button>
                    <button type="button" @click="active = (active + 1) % count" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 text-slate-200 transition hover:border-cyan-400/40 hover:text-white" aria-label="Next dashboard">
                        <span aria-hidden="true">→</span>
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 p-3 sm:p-4">
                @foreach($screenshots as $index => $shot)
                    <button type="button" @click="active = {{ $index }}" class="rounded-full px-4 py-2 text-sm font-semibold transition" :class="active === {{ $index }} ? 'bg-cyan-400 text-slate-950 shadow-lg shadow-cyan-500/20' : 'border border-white/10 bg-white/5 text-slate-300 hover:border-cyan-400/40 hover:text-white'">
                        {{ $shot['title'] }}
                    </button>
                @endforeach
            </div>

            <div class="space-y-5 p-3 sm:p-4">
                @foreach($screenshots as $index => $shot)
                    <article x-show="active === {{ $index }}" x-transition.opacity.duration.250ms class="overflow-hidden rounded-[1.75rem] border border-white/10 bg-slate-900/80 shadow-xl shadow-slate-950/30">
                        <div class="grid gap-0 lg:grid-cols-[1.05fr_0.95fr]">
                            <div class="relative overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-br {{ $shot['accent'] }}"></div>
                                <img src="{{ $shot['image'] }}" alt="{{ $shot['title'] }}" loading="lazy" decoding="async" class="relative h-full min-h-[260px] w-full object-cover sm:min-h-[340px] lg:min-h-[520px]" />
                            </div>
                            <div class="flex flex-col justify-between gap-6 p-6 sm:p-8">
                                <div class="space-y-5">
                                    <div class="inline-flex rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-cyan-200">{{ $shot['key'] }} dashboard</div>
                                    <div>
                                        <h3 class="text-2xl font-semibold text-white sm:text-3xl">{{ $shot['title'] }}</h3>
                                        <p class="mt-3 text-sm leading-7 text-slate-400">{{ $shot['summary'] }}</p>
                                    </div>
                                </div>
                                <div class="space-y-4">
                                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">Highlights</p>
                                    <ul class="space-y-3">
                                        @foreach($shot['features'] as $feature)
                                            <li class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-4 py-3 text-sm text-slate-200">
                                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-cyan-400/10 text-cyan-200">✓</span>
                                                {{ $feature }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <div class="flex flex-wrap gap-3 pt-2">
                                        <a href="{{ route('platform.demo-login') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-5 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-110">Demo Login</a>
                                        <button type="button" @click="active = (active + count - 1) % count" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-cyan-400/40">Previous</button>
                                        <button type="button" @click="active = (active + 1) % count" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-white transition hover:border-cyan-400/40">Next</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
