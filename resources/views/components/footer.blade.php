<footer id="contact" class="bg-slate-950 px-6 py-16 sm:px-8 lg:px-12">
    <div class="mx-auto max-w-7xl">
        <div class="grid gap-10 lg:grid-cols-[1.3fr_0.9fr_0.9fr]">
            <div class="space-y-5">
                <a href="#home" class="flex items-center gap-3 text-white">
                    <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-gradient-to-br from-[#4F46E5] via-[#7C3AED] to-[#06B6D4] text-lg font-semibold shadow-lg shadow-[#4f46e5]/20">M</div>
                    <div>
                        <p class="text-base font-semibold tracking-tight">MultiGym</p>
                        <p class="text-xs uppercase tracking-[0.32em] text-slate-400">SaaS</p>
                    </div>
                </a>
                <p class="max-w-xl text-sm leading-7 text-slate-400">Manage gyms, members, trainers, attendance and subscriptions from the real MultiGym SaaS platform.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.32em] text-slate-400">Platform</h3>
                <div class="mt-5 space-y-3 text-sm">
                    <a href="{{ route('platform.register') }}" class="block text-slate-300 transition hover:text-white">Start free trial</a>
                    <a href="{{ route('platform.demo-login') }}" class="block text-slate-300 transition hover:text-white">Demo login</a>
                    <a href="#pricing" class="block text-slate-300 transition hover:text-white">View pricing</a>
                </div>
            </div>
            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.32em] text-slate-400">Access</h3>
                <div class="mt-5 space-y-3 text-sm">
                    <a href="{{ route('platform.login') }}" class="block text-slate-300 transition hover:text-white">Platform login</a>
                    <a href="{{ route('platform.register') }}" class="block text-slate-300 transition hover:text-white">Create account</a>
                    <a href="{{ route('platform.dashboard') }}" class="block text-slate-300 transition hover:text-white">Owner dashboard</a>
                </div>
            </div>
        </div>
        <div class="mt-12 border-t border-white/10 pt-6 text-sm text-slate-500">© {{ date('Y') }} MultiGym. All rights reserved.</div>
    </div>
</footer>
