@props(['dashboardMetrics' => [], 'modules' => []])

<section id="home" class="relative overflow-hidden bg-slate-950 px-6 pb-20 pt-24 sm:px-8 lg:px-12">
    <div class="absolute inset-x-0 top-0 -z-10 h-96 bg-[radial-gradient(circle_at_top,_rgba(56,189,248,0.22),_transparent_55%)]"></div>
    <div class="absolute right-0 top-24 -z-10 h-72 w-72 rounded-full bg-gradient-to-br from-[#06b6d4]/30 to-transparent blur-3xl"></div>
    <div class="mx-auto grid max-w-7xl gap-16 lg:grid-cols-[0.95fr_1.05fr] lg:gap-24">
        <div class="max-w-2xl">
            <span class="inline-flex rounded-full border border-cyan-500/10 bg-cyan-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.35em] text-cyan-200">MultiGym SaaS</span>
            <h1 class="mt-8 text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">Manage gyms, teams and memberships from one unified owner dashboard.</h1>
            <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">MultiGym powers gym operators with real tenant-aware workflows, subscription controls, attendance tracking and workout plan management.</p>
            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ route('platform.register') }}" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#4f46e5] to-[#06b6d4] px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#4f46e5]/30 transition hover:brightness-110">Start free trial</a>
                <a href="{{ route('platform.demo-login') }}" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-6 py-3.5 text-sm font-semibold text-slate-100 transition hover:bg-white/10">Demo login</a>
            </div>
            <div class="mt-12 grid gap-4 sm:grid-cols-2">
                @foreach(array_slice($modules, 0, 2) as $module)
                    <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5 shadow-[0_20px_80px_rgba(15,23,42,0.35)]">
                        <h3 class="text-lg font-semibold text-white">{{ $module['name'] }}</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-400">{{ $module['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="relative overflow-hidden rounded-[2.25rem] border border-white/10 bg-slate-900/80 p-6 shadow-[0_50px_120px_rgba(15,23,42,0.35)] sm:p-8">
            <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-cyan-400/10 to-transparent"></div>
            <div class="flex items-center justify-between gap-3 rounded-3xl border border-white/10 bg-slate-950/80 px-5 py-5 shadow-inner shadow-black/20">
                <div>
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Owner dashboard preview</p>
                    <p class="mt-2 text-lg font-semibold text-white">Operational health at a glance</p>
                </div>
                <span class="rounded-full bg-cyan-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.24em] text-cyan-200">Real app data</span>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @foreach($dashboardMetrics as $metric)
                    <div class="rounded-[1.5rem] border border-white/10 bg-slate-950/90 p-5">
                        <p class="text-sm text-slate-400">{{ $metric['label'] }}</p>
                        <p class="mt-3 text-3xl font-semibold text-white">{{ $metric['value'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 rounded-[1.5rem] border border-white/10 bg-gradient-to-br from-slate-900 to-slate-950 p-5">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm uppercase tracking-[0.24em] text-slate-400">Recent activity</p>
                        <p class="mt-3 text-base font-semibold text-white">Workout plans, members and branch operations updated in real time.</p>
                    </div>
                </div>
                <div class="mt-5 grid gap-3 text-sm text-slate-300">
                    <div class="rounded-2xl bg-slate-900/70 p-4">New member attendance is recorded automatically when a gym checks in.</div>
                    <div class="rounded-2xl bg-slate-900/70 p-4">Subscription status and plan renewals are visible in the owner dashboard.</div>
                </div>
            </div>
        </div>
    </div>
</section>
