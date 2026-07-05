@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-md px-6 py-24 lg:px-8">
    <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-10 shadow-2xl shadow-slate-950/40">
        <div class="space-y-4 text-center">
            <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Platform login</p>
            <h1 class="text-3xl font-semibold text-white">Access your SaaS platform dashboard</h1>
            <p class="text-sm text-slate-400">Login to continue your subscription management and onboarding experience.</p>
        </div>
        <form method="POST" action="{{ route('login') }}" class="mt-10 space-y-6">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" required class="mt-3 w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" placeholder="you@example.com" />
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-3 w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" placeholder="********" />
            </div>
            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Login</button>
        </form>
    </div>
</div>
@endsection
