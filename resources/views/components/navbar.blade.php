<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/40 backdrop-blur-xl transition duration-500">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
        <a href="#home" class="flex items-center gap-3 text-white">
            <div class="flex h-12 w-12 items-center justify-center rounded-3xl bg-gradient-to-br from-[#4F46E5] via-[#7C3AED] to-[#06B6D4] text-lg font-semibold shadow-lg shadow-[#4f46e5]/20">M</div>
            <div>
                <p class="text-base font-semibold tracking-tight">MultiGym</p>
                <p class="text-xs uppercase tracking-[0.32em] text-slate-400">SaaS</p>
            </div>
        </a>

        <nav class="hidden items-center gap-8 lg:flex">
            <a href="#features" class="text-sm font-medium text-slate-300 transition hover:text-white">Features</a>
            <a href="#pricing" class="text-sm font-medium text-slate-300 transition hover:text-white">Pricing</a>
            <a href="#about" class="text-sm font-medium text-slate-300 transition hover:text-white">About</a>
            <a href="#contact" class="text-sm font-medium text-slate-300 transition hover:text-white">Contact</a>
        </nav>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ route('platform.login') }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10">Login</a>
            <a href="{{ route('platform.register') }}" class="rounded-full bg-gradient-to-r from-[#4F46E5] to-[#06B6D4] px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#4f46e5]/30 transition hover:brightness-105">Register</a>
            <a href="{{ route('platform.demo-login') }}" class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10">Demo Login</a>
        </div>

        <button @click="open = !open" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 p-2 text-slate-200 transition hover:bg-white/10 lg:hidden">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div x-show="open" x-transition class="border-t border-white/10 bg-slate-950/95 lg:hidden">
        <div class="space-y-2 px-6 py-5">
            <a href="#features" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Features</a>
            <a href="#pricing" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Pricing</a>
            <a href="#about" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">About</a>
            <a href="#contact" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Contact</a>
            <a href="{{ route('platform.login') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Login</a>
            <a href="{{ route('platform.register') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Register</a>
            <a href="{{ route('platform.demo-login') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Demo Login</a>
        </div>
    </div>
</header>
