@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-4xl px-6 py-20 lg:px-8">
    <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-10 shadow-2xl shadow-slate-950/40">
        <div class="space-y-4 text-center">
            <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Choose your plan</p>
            <h1 class="text-4xl font-semibold text-white">Select the subscription that fits your gym.</h1>
            <p class="text-base leading-8 text-slate-400">No billing gateway yet — this step is a demo-ready onboarding flow.</p>
        </div>

        <form method="POST" action="{{ route('platform.choose-subscription.store') }}" class="mt-10 space-y-6">
            @csrf
            <div class="grid gap-6 lg:grid-cols-3">
                @php
                    $plans = [
                        ['id'=>'basic','name'=>'Basic','price'=>'$49/mo','highlight'=>false],
                        ['id'=>'professional','name'=>'Professional','price'=>'$99/mo','highlight'=>true],
                        ['id'=>'enterprise','name'=>'Enterprise','price'=>'$199/mo','highlight'=>false],
                    ];
                @endphp
                @foreach($plans as $plan)
                    <label class="cursor-pointer rounded-[2rem] border border-white/10 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/30 transition hover:border-cyan-400">
                        <input type="radio" name="plan" value="{{ $plan['id'] }}" class="peer sr-only" required />
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-lg font-semibold text-white">{{ $plan['name'] }}</p>
                                    <p class="mt-2 text-sm text-slate-400">{{ $plan['price'] }}</p>
                                </div>
                                @if($plan['highlight'])
                                    <span class="rounded-full bg-cyan-500/15 px-3 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-cyan-200">Recommended</span>
                                @endif
                            </div>
                            <p class="text-sm leading-7 text-slate-400">Includes essential gym management, reporting, and team workflows.</p>
                        </div>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Continue to Complete</button>
        </form>
    </div>
</div>
@endsection
