<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-white/5 bg-slate-950/50 backdrop-blur-2xl transition duration-500">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
            <a href="#home" class="group flex items-center gap-3 text-white transition">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-[#4F46E5] via-[#7C3AED] to-[#06B6D4] text-lg font-semibold shadow-lg shadow-[#4f46e5]/25 transition group-hover:scale-105">M</div>
            <div>
                <p class="text-base font-bold tracking-tight">MultiGym</p>
            </div>
        </a>

        <nav class="hidden items-center gap-8 lg:flex">
            <a href="#features" class="text-sm font-medium text-slate-300 transition hover:text-white hover:text-cyan-200">Features</a>
            <a href="#pricing" class="text-sm font-medium text-slate-300 transition hover:text-white hover:text-cyan-200">Pricing</a>
            <a href="#about" class="text-sm font-medium text-slate-300 transition hover:text-white hover:text-cyan-200">About</a>
            <a href="#contact" class="text-sm font-medium text-slate-300 transition hover:text-white hover:text-cyan-200">Contact</a>
        </nav>

        <div class="hidden items-center gap-2 lg:flex">
            <div class="flex items-center gap-2 rounded-full border border-white/5 bg-white/5 p-1">
                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">Sign In</a>
                <a href="{{ route('admin.login') }}" class="rounded-full border border-purple-500/20 bg-purple-600/10 px-4 py-2 text-sm font-medium text-purple-300 transition hover:bg-purple-600/20">Admin</a>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('platform.register') }}" class="rounded-full bg-gradient-to-r from-[#4F46E5] to-[#06B6D4] px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-[#4f46e5]/30 transition hover:brightness-110">Get Started</a>
                <a href="{{ route('platform.demo-login') }}" class="rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 text-sm font-medium text-cyan-200 transition hover:bg-cyan-400/20 hover:border-cyan-400/50">Try Demo</a>
            </div>
        </div>

        <button @click="open = !open" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 p-2 text-slate-200 transition hover:bg-white/10 lg:hidden">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>

    <div x-show="open" x-transition class="border-t border-white/5 bg-slate-950/95 backdrop-blur-xl lg:hidden">
        <div class="space-y-1 px-6 py-4">
            <a href="#features" class="block rounded-xl px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">Features</a>
            <a href="#pricing" class="block rounded-xl px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">Pricing</a>
            <a href="#about" class="block rounded-xl px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">About</a>
            <a href="#contact" class="block rounded-xl px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">Contact</a>
            <div class="border-t border-white/10 py-3">
                <a href="{{ route('login') }}" class="block rounded-xl px-4 py-2 text-sm font-medium text-slate-200 transition hover:bg-white/10 hover:text-white">Sign In</a>
                <a href="{{ route('admin.login') }}" class="block rounded-xl px-4 py-2 text-sm font-medium text-purple-300 transition hover:bg-purple-600/20">Admin Portal</a>
            </div>
            <a href="{{ route('platform.register') }}" class="block rounded-xl px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-[#4F46E5] to-[#06B6D4] text-center">Get Started</a>
            <a href="{{ route('platform.demo-login') }}" class="block rounded-xl px-4 py-2 text-sm font-medium text-cyan-200 border border-cyan-400/30 bg-cyan-400/10 text-center transition hover:bg-cyan-400/20">Try Demo</a>
        </div>
    </div>
</header>
