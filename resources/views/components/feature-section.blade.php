@props(['features' => []])

<section id="features" class="bg-slate-950 px-6 py-24 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-12 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
            <div class="max-w-2xl space-y-6">
                <p class="inline-flex rounded-full border border-cyan-500/15 bg-cyan-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.35em] text-cyan-200">Platform features</p>
                <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">Built around the gym workflows your team uses every day.</h2>
                <p class="text-lg leading-8 text-slate-300">MultiGym supports member, trainer, attendance, payment and subscription operations for real gym management workflows.</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($features as $feature)
                    <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-8 shadow-[0_30px_80px_rgba(15,23,42,0.25)]">
                        <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-500/10 text-cyan-300">✓</div>
                        <h3 class="mt-6 text-xl font-semibold text-white">{{ $feature['name'] }}</h3>
                        <p class="mt-4 text-sm leading-7 text-slate-300">{{ $feature['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
