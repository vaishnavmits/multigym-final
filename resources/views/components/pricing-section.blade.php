@props(['plans' => []])

<section id="pricing" class="bg-slate-900 px-6 py-24 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <p class="inline-flex rounded-full border border-cyan-500/15 bg-cyan-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.35em] text-cyan-200">Subscription plans</p>
                <h2 class="mt-6 text-3xl font-semibold tracking-tight text-white sm:text-4xl">Active plans configured in the application.</h2>
                <p class="mt-4 text-lg leading-8 text-slate-300">This section loads plan data from the database so the public homepage reflects the actual SaaS product configuration.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-sm text-slate-400">
                <span class="rounded-full border border-white/10 bg-white/5 px-4 py-2">Live pricing data</span>
                <span class="rounded-full border border-transparent bg-cyan-500/10 px-4 py-2 text-cyan-200">Updated from the app</span>
            </div>
        </div>

        @if($plans->isNotEmpty())
            <div class="mt-12 grid gap-6 xl:grid-cols-3">
                @foreach($plans as $plan)
                    <article class="rounded-[2rem] border border-white/10 bg-slate-950/80 p-8 shadow-[0_20px_80px_rgba(15,23,42,0.22)]">
                        <p class="text-sm font-semibold uppercase tracking-[0.32em] text-slate-400">{{ $plan->name }}</p>
                        <h3 class="mt-4 text-3xl font-semibold text-white">${{ number_format($plan->price, 2) }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-300">Billed every {{ $plan->billing_interval }} {{ $plan->interval_unit }}</p>
                        <ul class="mt-8 space-y-4 text-sm text-slate-300">
                            @if(is_iterable($plan->features) && count($plan->features))
                                @foreach($plan->features as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            @else
                                <li>Manage gyms, members and trainers</li>
                                <li>Track attendance and workout plans</li>
                                <li>Process payments and subscriptions</li>
                            @endif
                        </ul>
                        <a href="{{ route('platform.register') }}" class="mt-8 inline-flex w-full items-center justify-center rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-slate-950 transition hover:brightness-105">Choose {{ $plan->name }}</a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="mt-12 rounded-[2rem] border border-white/10 bg-slate-950/80 p-10 text-slate-300 shadow-[0_20px_80px_rgba(15,23,42,0.22)]">
                <p class="text-lg font-semibold text-white">No subscription plans are configured yet.</p>
                <p class="mt-3 text-sm leading-7">Add subscription plans in the application and they will appear here automatically.</p>
            </div>
        @endif
    </div>
</section>
