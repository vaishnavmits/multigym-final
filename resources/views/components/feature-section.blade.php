@props(['features' => []])

<section id="features" class="relative bg-slate-950 px-6 py-32 sm:px-8 lg:px-12 overflow-hidden">
    <div class="absolute top-20 right-20 -z-10 h-96 w-96 rounded-full bg-gradient-to-br from-cyan-500/10 to-transparent blur-3xl"></div>
    <div class="absolute bottom-20 left-10 -z-10 h-80 w-80 rounded-full bg-gradient-to-tr from-purple-500/10 to-transparent blur-3xl"></div>
    
    <div class="mx-auto max-w-7xl">
        <div class="text-center mb-20">
            <div class="inline-flex rounded-full border border-cyan-500/20 bg-cyan-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.4em] text-cyan-200 backdrop-blur-sm mb-6">
                💡 Key Benefits
            </div>
            <h2 class="text-4xl sm:text-5xl font-bold tracking-tight text-white leading-tight mb-4">
                Powerful Features for Modern Gym Management
            </h2>
            <p class="text-lg text-slate-300 max-w-2xl mx-auto">
                Everything you need to manage gyms, branches, members, trainers, memberships, attendance, payments, and subscriptions from one intelligent cloud platform.
            </p>
        </div>
        
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Gyms -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        📈
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Gyms</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Manage multiple gyms from a single cloud platform with centralized settings and business operations.</p>
                </div>
            </div>

            <!-- Branches -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        ☁️
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Branches</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Organize and manage multiple branches with independent operations while maintaining centralized control.</p>
                </div>
            </div>

            <!-- Members -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        ⏱️
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Members</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Register members, manage profiles, memberships, attendance, and fitness journeys efficiently.</p>
                </div>
            </div>

            <!-- Trainers -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        🔒
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Trainers</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Manage trainer profiles, schedules, assigned members, and workout programs with ease.</p>
                </div>
            </div>

            <!-- Memberships -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        😊
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Memberships</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Create flexible membership plans, renew subscriptions, manage expiries, and pricing.</p>
                </div>
            </div>

            <!-- Attendance -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        📊
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Attendance</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Track member check-ins and attendance across all branches with accurate reporting.</p>
                </div>
            </div>

            <!-- Workout Plans -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        📈
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Workout Plans</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Create personalized workout plans and assign them to members for better fitness management.</p>
                </div>
            </div>

            <!-- Payments -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        ☁️
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Payments</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Record payments, generate receipts, manage billing history, and monitor revenue securely.</p>
                </div>
            </div>

            <!-- Subscriptions -->
            <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-cyan-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-cyan-500/10 backdrop-blur-sm overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/0 via-transparent to-purple-500/0 group-hover:from-cyan-500/10 group-hover:to-purple-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-500/20 to-cyan-500/10 text-cyan-300 transition group-hover:from-cyan-500/30 group-hover:to-cyan-500/20 group-hover:scale-110 text-2xl">
                        ⏱️
                    </div>
                    <h3 class="mt-6 text-lg font-bold text-white transition group-hover:text-cyan-200">Subscriptions</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">Manage subscription plans, billing cycles, renewals, and platform access efficiently.</p>
                </div>
            </div>
        </div>
    </div>
</section>
