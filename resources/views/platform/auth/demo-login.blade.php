@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
    <div class="mx-auto max-w-3xl text-center">
        <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Demo Login</p>
        <h1 class="mt-4 text-4xl font-semibold text-white sm:text-5xl">Choose the role you want to explore.</h1>
        <p class="mt-4 text-base leading-8 text-slate-400">Pick a demo account to enter the matching read-only workspace. Every demo session runs in Demo Mode.</p>
    </div>

    <div class="mt-14 grid gap-6 lg:grid-cols-3">
        @foreach([
            [
                'icon' => '👑',
                'title' => 'Owner Demo',
                'description' => 'Explore the complete gym management platform including dashboard, members, trainers, payments, reports, subscriptions and settings.',
                'button' => 'Login as Owner',
                'route' => 'platform.demo-login.owner',
                'accent' => 'from-cyan-400/20 via-sky-500/10 to-blue-600/20',
            ],
            [
                'icon' => '🏋️',
                'title' => 'Trainer Demo',
                'description' => 'Manage assigned members, attendance, workout plans and schedules.',
                'button' => 'Login as Trainer',
                'route' => 'platform.demo-login.trainer',
                'accent' => 'from-sky-400/20 via-cyan-500/10 to-teal-500/20',
            ],
            [
                'icon' => '💪',
                'title' => 'Member Demo',
                'description' => 'View workouts, attendance, membership details and progress.',
                'button' => 'Login as Member',
                'route' => 'platform.demo-login.member',
                'accent' => 'from-blue-400/20 via-sky-500/10 to-cyan-500/20',
            ],
        ] as $card)
            <div class="group relative overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/90 p-8 shadow-2xl shadow-slate-950/40 transition duration-300 hover:-translate-y-1 hover:border-cyan-400/30 hover:shadow-cyan-500/10">
                <div class="absolute inset-0 bg-gradient-to-br opacity-80 {{ $card['accent'] }}"></div>
                <div class="relative flex h-full flex-col">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-3xl border border-white/10 bg-white/10 text-3xl shadow-lg shadow-slate-950/30 transition group-hover:scale-105">
                            {{ $card['icon'] }}
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.28em] text-cyan-200/80">Demo role</p>
                            <h2 class="mt-1 text-2xl font-semibold text-white">{{ $card['title'] }}</h2>
                        </div>
                    </div>

                    <p class="mt-6 text-sm leading-7 text-slate-300">{{ $card['description'] }}</p>

                    <form method="GET" action="{{ route($card['route']) }}" class="mt-8">
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition duration-300 hover:brightness-110">
                            {{ $card['button'] }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-10 rounded-[2rem] border border-cyan-400/20 bg-cyan-400/10 p-6 text-center text-sm leading-7 text-cyan-50 shadow-lg shadow-cyan-500/10">
        Demo Mode: You are exploring sample data. Changes are disabled.
    </div>
</div>
@endsection
