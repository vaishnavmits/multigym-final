@props(['modules' => []])

<section id="about" class="relative bg-slate-950 px-6 py-32 sm:px-8 lg:px-12 overflow-hidden">
    <div class="absolute top-20 right-20 -z-10 h-96 w-96 rounded-full bg-gradient-to-br from-purple-500/15 to-transparent blur-3xl"></div>
    <div class="absolute bottom-20 left-10 -z-10 h-80 w-80 rounded-full bg-gradient-to-tr from-cyan-500/10 to-transparent blur-3xl"></div>
    
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-16 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <!-- Left Side - Story -->
            <div class="max-w-2xl space-y-8">
                <div class="inline-flex rounded-full border border-purple-500/20 bg-purple-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.4em] text-purple-200 backdrop-blur-sm">
                    📚 Our Story
                </div>
                
                <div>
                    <h2 class="text-4xl sm:text-5xl font-bold tracking-tight text-white leading-tight">
                        About MultiGym
                    </h2>
                </div>
                
                <div class="space-y-6 text-slate-300">
                    <p class="text-lg leading-8">
                        MultiGym is a modern cloud-based gym management platform built to simplify the way fitness businesses operate.
                    </p>
                    
                    <p class="text-base leading-8">
                        Whether you manage a single fitness studio or multiple branches, our platform helps streamline daily operations, improve customer experience, and support business growth through an intuitive and scalable solution.
                    </p>
                    
                    <p class="text-base leading-8">
                        Designed with gym owners in mind, MultiGym combines reliability, simplicity, and powerful automation to help you spend less time on administration and more time growing your business and serving your members.
                    </p>
                </div>
                
                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="{{ route('platform.register') }}" class="inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-purple-600 to-cyan-600 px-6 py-3 text-sm font-semibold text-white transition hover:brightness-110 shadow-lg shadow-purple-500/30">
                        Get Started Now
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Right Side - Value Cards -->
            <div class="grid gap-6 sm:grid-cols-2">
                <!-- Cloud Based -->
                <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-purple-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-purple-500/10 backdrop-blur-sm overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/0 via-transparent to-cyan-500/0 group-hover:from-purple-500/10 group-hover:to-cyan-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    <div class="relative">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500/20 to-cyan-500/20 text-3xl transition group-hover:scale-110 group-hover:from-purple-500/30 group-hover:to-cyan-500/30">
                            ☁️
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-white transition group-hover:text-purple-200">
                            Cloud Based
                        </h3>
                        <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">
                            Access your gym management platform from anywhere, anytime.
                        </p>
                    </div>
                </div>

                <!-- Scalable -->
                <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-purple-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-purple-500/10 backdrop-blur-sm overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/0 via-transparent to-cyan-500/0 group-hover:from-purple-500/10 group-hover:to-cyan-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    <div class="relative">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500/20 to-cyan-500/20 text-3xl transition group-hover:scale-110 group-hover:from-purple-500/30 group-hover:to-cyan-500/30">
                            📈
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-white transition group-hover:text-purple-200">
                            Scalable
                        </h3>
                        <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">
                            Grow from one gym to multiple branches seamlessly.
                        </p>
                    </div>
                </div>

                <!-- Secure -->
                <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-purple-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-purple-500/10 backdrop-blur-sm overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/0 via-transparent to-cyan-500/0 group-hover:from-purple-500/10 group-hover:to-cyan-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    <div class="relative">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500/20 to-cyan-500/20 text-3xl transition group-hover:scale-110 group-hover:from-purple-500/30 group-hover:to-cyan-500/30">
                            🔒
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-white transition group-hover:text-purple-200">
                            Secure
                        </h3>
                        <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">
                            Enterprise-grade security to protect your business data.
                        </p>
                    </div>
                </div>

                <!-- Business Focused -->
                <div class="group relative rounded-2xl border border-white/10 bg-gradient-to-br from-slate-900/60 to-slate-950/60 p-8 shadow-lg shadow-black/20 transition hover:border-purple-400/40 hover:bg-gradient-to-br hover:from-slate-900/80 hover:to-slate-900/50 hover:shadow-lg hover:shadow-purple-500/10 backdrop-blur-sm overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/0 via-transparent to-cyan-500/0 group-hover:from-purple-500/10 group-hover:to-cyan-500/10 opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    <div class="relative">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500/20 to-cyan-500/20 text-3xl transition group-hover:scale-110 group-hover:from-purple-500/30 group-hover:to-cyan-500/30">
                            💼
                        </div>
                        <h3 class="mt-6 text-xl font-bold text-white transition group-hover:text-purple-200">
                            Business Focused
                        </h3>
                        <p class="mt-3 text-sm leading-7 text-slate-400 transition group-hover:text-slate-300">
                            Built specifically for fitness business growth and success.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-20"></div>
    </div>
</section>
