@props(['plans' => []])

<section id="pricing" class="relative bg-slate-900 px-6 py-32 sm:px-8 lg:px-12 overflow-hidden">
    <div class="absolute top-32 left-20 -z-10 h-96 w-96 rounded-full bg-gradient-to-br from-indigo-500/15 to-transparent blur-3xl"></div>
    <div class="absolute bottom-20 right-10 -z-10 h-80 w-80 rounded-full bg-gradient-to-tl from-cyan-500/10 to-transparent blur-3xl"></div>
    
    <div class="mx-auto max-w-7xl">
        <div class="text-center mb-20">
            <div class="inline-flex rounded-full border border-cyan-500/20 bg-cyan-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.4em] text-cyan-200 backdrop-blur-sm mb-6">
                💎 Flexible Plans
            </div>
            <h2 class="text-4xl sm:text-5xl font-bold tracking-tight text-white leading-tight mb-4">
                Plans for every gym size.
            </h2>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                Choose the perfect plan for your gym operations. Upgrade or downgrade anytime.
            </p>
        </div>

        <div class="grid gap-8 lg:grid-cols-3 max-w-6xl mx-auto">
            <!-- Starter Plan -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:shadow-lg hover:shadow-cyan-500/15 backdrop-blur-sm h-full flex flex-col">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/5 group-hover:to-purple-500/5 opacity-0 group-hover:opacity-100 transition duration-500 rounded-2xl"></div>
                
                <div class="relative">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-amber-500/20 to-amber-600/10 text-amber-300 text-xl">
                        🥉
                    </div>
                    
                    <h3 class="mt-6 text-2xl font-bold text-white">Starter Plan</h3>
                    <p class="mt-2 text-sm text-slate-400">Best for small gyms and personal trainers</p>
                    
                    <div class="mt-6 flex items-baseline gap-1">
                        <span class="text-5xl font-bold text-white">₹999</span>
                        <span class="text-slate-400">/month</span>
                    </div>
                    
                    <ul class="mt-8 space-y-4 flex-grow">
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">1 Gym</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">1 Branch</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Up to 100 Members</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Up to 5 Trainers</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Member Management</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Attendance Tracking</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-slate-700/50 text-slate-500 mt-0.5">✗</span>
                            <span class="text-sm text-slate-500">Reports & Analytics</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-slate-700/50 text-slate-500 mt-0.5">✗</span>
                            <span class="text-sm text-slate-500">WhatsApp Integration</span>
                        </li>
                    </ul>
                    
                    <a href="{{ route('platform.register', ['plan_id' => $plans->where('slug', 'starter')->first()?->id ?? '']) }}" class="mt-8 block w-full rounded-full border border-white/10 bg-white/5 px-6 py-3 text-center text-sm font-semibold text-white transition hover:bg-white/10 hover:border-white/20">
                        Get Started
                    </a>
                </div>
            </div>

            <!-- Professional Plan (Most Popular) -->
            <div class="group relative lg:scale-105 lg:ring-2 lg:ring-cyan-500/30 rounded-2xl border border-cyan-400/40 bg-gradient-to-br from-slate-900/80 to-slate-950/60 p-8 shadow-2xl shadow-cyan-500/20 transition hover:border-cyan-400/60 hover:shadow-2xl hover:shadow-cyan-500/30 backdrop-blur-sm h-full flex flex-col">
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                    <span class="inline-flex rounded-full border border-amber-400/50 bg-gradient-to-r from-amber-500/20 to-amber-600/20 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.3em] text-amber-200 backdrop-blur-sm shadow-lg shadow-amber-500/10">
                        ⭐ Most Popular
                    </span>
                </div>
                
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 via-transparent to-purple-500/5 group-hover:from-cyan-500/15 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500 rounded-2xl"></div>
                
                <div class="relative">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-cyan-500/30 to-cyan-600/20 text-cyan-300 text-xl">
                        🥈
                    </div>
                    
                    <h3 class="mt-6 text-2xl font-bold text-white">Professional Plan</h3>
                    <p class="mt-2 text-sm text-slate-300">Best for growing gyms</p>
                    
                    <div class="mt-6 flex items-baseline gap-1">
                        <span class="text-5xl font-bold text-white">₹2,499</span>
                        <span class="text-slate-300">/month</span>
                    </div>
                    
                    <ul class="mt-8 space-y-4 flex-grow">
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">Up to 500 Members</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">Up to 20 Trainers</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">Up to 3 Branches</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">Advanced Reporting</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">Email Notifications</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">Activity Logs</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">WhatsApp Receipt Sharing</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-cyan-500/20 text-cyan-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-100">Advanced Dashboard</span>
                        </li>
                    </ul>
                    
                    <a href="{{ route('platform.register', ['plan_id' => $plans->where('slug', 'professional')->first()?->id ?? '']) }}" class="mt-8 block w-full rounded-full bg-gradient-to-r from-cyan-500 via-cyan-400 to-cyan-500 px-6 py-3 text-center text-sm font-semibold text-slate-950 transition hover:brightness-110 shadow-lg shadow-cyan-500/30 hover:shadow-lg hover:shadow-cyan-500/50">
                        Start Free Trial
                    </a>
                </div>
            </div>

            <!-- Enterprise Plan -->
            <div class="group relative rounded-2xl border border-amber-500/30 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-amber-500/10 transition hover:border-amber-400/50 hover:shadow-lg hover:shadow-amber-500/20 backdrop-blur-sm h-full flex flex-col">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-500/5 via-transparent to-orange-500/0 group-hover:from-amber-500/10 group-hover:to-orange-500/5 opacity-0 group-hover:opacity-100 transition duration-500 rounded-2xl"></div>
                
                <div class="relative">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-gradient-to-br from-amber-500/20 to-orange-600/10 text-amber-300 text-xl">
                        🥇
                    </div>
                    
                    <h3 class="mt-6 text-2xl font-bold text-white">Enterprise Plan</h3>
                    <p class="mt-2 text-sm text-slate-400">Best for large gyms & chains</p>
                    
                    <div class="mt-6 flex items-baseline gap-1">
                        <span class="text-5xl font-bold text-white">₹4,999</span>
                        <span class="text-slate-400">/month</span>
                    </div>
                    
                    <ul class="mt-8 space-y-4 flex-grow">
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Unlimited Members</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Unlimited Trainers</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Unlimited Branches</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Custom Branding</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Theme Customization</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Priority Support</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Data Export</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-amber-500/20 text-amber-300 mt-0.5">✓</span>
                            <span class="text-sm text-slate-300">Future Feature Access</span>
                        </li>
                    </ul>
                    
                    <a href="{{ route('platform.register', ['plan_id' => $plans->where('slug', 'enterprise')->first()?->id ?? '']) }}" class="mt-8 block w-full rounded-full border border-amber-500/50 bg-gradient-to-r from-amber-600/20 to-orange-600/20 px-6 py-3 text-center text-sm font-semibold text-amber-100 transition hover:from-amber-600/30 hover:to-orange-600/30 hover:border-amber-400/70">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
