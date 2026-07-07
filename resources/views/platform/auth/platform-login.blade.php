@extends('platform.auth.layout')

@section('content')
<div class="space-y-8">
    <div class="text-center">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-3xl bg-gradient-to-br from-cyan-400 via-sky-500 to-blue-600 text-2xl font-black text-slate-950 shadow-lg shadow-cyan-500/20">M</div>
        <h1 class="mt-6 text-2xl font-semibold text-white">Platform Administration</h1>
        <p class="mt-2 text-sm text-slate-400">Authorized Platform Administrators Only</p>
    </div>

    <form method="POST" action="{{ route('platform.login.post') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-300">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="mt-3 w-full rounded-3xl border border-slate-800 bg-slate-950/90 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/20" />
            @error('email')
                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required class="mt-3 w-full rounded-3xl border border-slate-800 bg-slate-950/90 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none focus:ring-2 focus:ring-cyan-500/20" />
            @error('password')
                <p class="mt-2 text-sm text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3 text-sm text-slate-300">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-cyan-500 focus:ring-cyan-400/80" />
                Remember Me
            </label>
        </div>

        <button type="submit" class="w-full rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-4 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Sign In</button>
    </form>

    <p class="text-center text-xs uppercase tracking-[0.28em] text-slate-500">Authorized Platform Administrators Only</p>
</div>
@endsection
