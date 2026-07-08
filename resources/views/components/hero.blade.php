@props(['dashboardMetrics' => [], 'modules' => []])

<section id="home" class="relative overflow-hidden bg-slate-950 px-6 pb-24 pt-32 sm:px-8 lg:px-12">
    <div class="absolute inset-x-0 top-0 -z-10 h-96 bg-[radial-gradient(circle_at_top,_rgba(56,189,248,0.25),_transparent_55%)]"></div>
    <div class="absolute right-0 top-24 -z-10 h-72 w-72 rounded-full bg-gradient-to-br from-[#06b6d4]/35 to-transparent blur-3xl"></div>
    <div class="absolute left-20 top-32 -z-10 h-64 w-64 rounded-full bg-gradient-to-tr from-[#4F46E5]/20 to-transparent blur-3xl"></div>
    
    <div class="mx-auto grid max-w-7xl gap-20 lg:grid-cols-[0.95fr_1.05fr] lg:gap-28">
        <div class="max-w-2xl">
            <div class="inline-flex rounded-full border border-cyan-500/20 bg-cyan-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.4em] text-cyan-200 backdrop-blur-sm">
                🚀 Cloud Gym Management Platform
            </div>
            
            <h1 class="mt-8 text-5xl font-bold tracking-tight text-white sm:text-6xl lg:text-7xl leading-tight">
                Run Your Gym Smarter with MultiGym
            </h1>
            
            <p class="mt-8 max-w-xl text-lg leading-8 text-slate-300">
                Manage members, trainers, branches, memberships, attendance, and business operations from one powerful cloud platform designed for modern fitness businesses. Scale from a single studio to a chain of gyms effortlessly.
            </p>
            
            <div class="mt-12 flex flex-wrap gap-4">
                <a href="{{ route('platform.register') }}" class="group inline-flex items-center justify-center rounded-full bg-gradient-to-r from-[#4f46e5] via-[#7C3AED] to-[#06b6d4] px-8 py-4 text-sm font-semibold text-white shadow-lg shadow-[#4f46e5]/40 transition hover:shadow-xl hover:shadow-[#4f46e5]/50 hover:brightness-110">
                    <span>Start Free Trial</span>
                    <svg class="ml-2 h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </a>
                <a href="{{ route('platform.demo-login') }}" class="group inline-flex items-center justify-center rounded-full border border-cyan-400/40 bg-cyan-400/10 px-8 py-4 text-sm font-semibold text-cyan-200 shadow-lg shadow-cyan-500/10 transition hover:bg-cyan-400/20 hover:border-cyan-400/60">
                    Try Demo
                    <svg class="ml-2 h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                </a>
            </div>
            
            <div class="mt-8"></div>
        </div>

        <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-slate-900/60 shadow-2xl shadow-cyan-500/10 backdrop-blur-xl">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-cyan-400/50 to-transparent"></div>
            <div class="absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-cyan-400/10 to-transparent"></div>
            
            <div class="relative p-8 sm:p-10">
                <div class="flex items-center justify-between gap-4 rounded-2xl border border-white/10 bg-slate-950/50 px-6 py-5 shadow-inner shadow-black/20 backdrop-blur-sm">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.3em] text-slate-400">Platform Features</p>
                        <p class="mt-3 text-lg font-bold text-white">Built for Modern Fitness Businesses</p>
                    </div>
                    <span class="rounded-full bg-cyan-500/20 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-cyan-200">Cloud Based</span>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-white/10 bg-slate-950/70 p-6 transition hover:border-cyan-400/20 hover:bg-slate-900/50 backdrop-blur-sm">
                        <p class="text-sm font-bold text-cyan-200">✓ Member Management</p>
                        <p class="mt-2 text-xs text-slate-400">Manage registrations, profiles, and memberships</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-950/70 p-6 transition hover:border-cyan-400/20 hover:bg-slate-900/50 backdrop-blur-sm">
                        <p class="text-sm font-bold text-cyan-200">✓ Attendance Tracking</p>
                        <p class="mt-2 text-xs text-slate-400">Real-time attendance and check-in records</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-950/70 p-6 transition hover:border-cyan-400/20 hover:bg-slate-900/50 backdrop-blur-sm">
                        <p class="text-sm font-bold text-cyan-200">✓ Payment Processing</p>
                        <p class="mt-2 text-xs text-slate-400">Secure billing and subscription management</p>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-slate-950/70 p-6 transition hover:border-cyan-400/20 hover:bg-slate-900/50 backdrop-blur-sm">
                        <p class="text-sm font-bold text-cyan-200">✓ Business Reports</p>
                        <p class="mt-2 text-xs text-slate-400">Insights and analytics for growth</p>
                    </div>
                </div>

                <div class="mt-8 rounded-2xl border border-green-400/20 bg-gradient-to-br from-green-500/10 to-slate-950/50 p-6 shadow-lg shadow-green-500/5 backdrop-blur-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.28em] text-green-200">99.9% Uptime Guarantee</p>
                            <p class="mt-3 text-base font-semibold text-white">Real-time operations updated continuously.</p>
                        </div>
                    </div>
                            <p class="mt-2 text-xs text-slate-300">Built on modern cloud infrastructure with automatic backups and security</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
