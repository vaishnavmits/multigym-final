@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-3xl px-6 py-24 lg:px-8">
    <div class="rounded-[2rem] border border-cyan-400/20 bg-slate-950/90 p-12 text-center shadow-2xl shadow-slate-950/40">
        <div class="mx-auto inline-flex h-20 w-20 items-center justify-center rounded-full bg-cyan-400/10 text-4xl text-cyan-300">
            ✓
        </div>
        <h1 class="mt-8 text-4xl font-semibold text-white">Registration complete</h1>
        <p class="mt-4 text-base leading-8 text-slate-400">Your gym registration is complete. An owner account has been created and your onboarding is ready to continue.</p>
        <div class="mt-10 flex flex-col gap-4 sm:flex-row sm:justify-center">
            <a href="{{ route('platform.login') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-8 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20">Go to Login</a>
            <a href="{{ route('platform.home') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 px-8 py-4 text-sm font-semibold text-white transition hover:border-cyan-300">Return Home</a>
        </div>
    </div>
</div>
@endsection
