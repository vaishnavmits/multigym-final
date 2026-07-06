@props(['modules' => []])

<section id="about" class="bg-slate-950 px-6 py-24 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
            <div class="space-y-6">
                <p class="inline-flex rounded-full border border-violet-500/15 bg-violet-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.35em] text-violet-200">Platform capabilities</p>
                <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">Operate your gym business with member, trainer and billing workflows.</h2>
                <p class="text-lg leading-8 text-slate-300">MultiGym is built around member management, attendance tracking, payment recording and subscription administration for active gym operations.</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-2">
                @foreach($modules as $module)
                    <article class="rounded-3xl border border-white/10 bg-slate-900/70 p-8 shadow-[0_30px_80px_rgba(15,23,42,0.25)]">
                        <h3 class="text-xl font-semibold text-white">{{ $module['name'] }}</h3>
                        <p class="mt-4 text-sm leading-7 text-slate-300">{{ $module['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
