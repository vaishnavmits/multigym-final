<!DOCTYPE html>
<html lang="en" class="h-full" x-data="{ navOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MultiGym SaaS Platform</title>
    <meta name="description" content="Run your gym smarter with MultiGym SaaS. Member, trainer, attendance, payments, reports and more." />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    @php
        $currentUser = auth()->user();
        $isDemoMode = session('demo_mode') || in_array(optional($currentUser)->email, ['demo-owner@example.com', 'demo-trainer@example.com', 'demo-member@example.com'], true);
    @endphp

    @if($isDemoMode)
        <div class="fixed inset-x-0 top-0 z-[80] border-b border-cyan-400/20 bg-cyan-400/10 px-4 py-3 text-center text-sm font-medium text-cyan-50 backdrop-blur-xl sm:px-6">
            <div class="font-semibold">Demo Mode</div>
            <div>You are viewing sample data.</div>
            <div>Changes are disabled.</div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const patterns = ['add', 'create', 'edit', 'delete', 'import', 'export', 'upload', 'settings save', 'subscription changes', 'subscription'];
                const shouldHide = (value) => {
                    const text = (value || '').toLowerCase();
                    return patterns.some((pattern) => text.includes(pattern));
                };

                document.querySelectorAll('a, button, input[type="submit"], input[type="button"]').forEach((element) => {
                    const label = [element.textContent, element.value, element.getAttribute('title'), element.getAttribute('aria-label')].join(' ');
                    if (shouldHide(label)) {
                        element.style.display = 'none';
                        element.setAttribute('disabled', 'disabled');
                    }
                });
            });
        </script>
    @endif

    <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(34,211,238,0.16),_transparent_20%),radial-gradient(circle_at_top_right,_rgba(14,165,233,0.16),_transparent_25%),linear-gradient(135deg,_#020617_0%,_#07111f_45%,_#030712_100%)]">
        <header class="sticky top-0 z-50 border-b border-white/10 bg-slate-950/70 backdrop-blur-2xl">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
                <a href="{{ route('platform.home') }}" class="flex items-center gap-3 text-white transition hover:opacity-90">
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-blue-600 text-lg font-bold shadow-lg shadow-cyan-500/20">M</div>
                    <div>
                        <p class="text-base font-semibold">MultiGym</p>
                        <span class="text-xs text-slate-400">SaaS Platform</span>
                    </div>
                </a>

                <nav class="hidden items-center gap-7 lg:flex">
                    <a href="{{ route('platform.home') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">Home</a>
                    <a href="{{ route('platform.features') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">Features</a>
                    <a href="{{ route('platform.pricing') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">Pricing</a>
                    <a href="{{ route('platform.demo-login') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">Demo Login</a>
                    <a href="{{ route('platform.about') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">About</a>
                    <a href="{{ route('platform.contact') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">Contact</a>
                    <a href="{{ route('platform.faq') }}" class="text-sm font-medium text-slate-300 transition hover:text-white">FAQ</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('platform.demo-login') }}" class="hidden rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-cyan-400/50 hover:text-white sm:inline-flex">Demo Login</a>
                    <a href="{{ route('platform.register') }}" class="inline-flex rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-110">Start Free Trial</a>
                </div>

                <button @click="navOpen = !navOpen" class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 p-2 text-slate-200 lg:hidden">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            <div x-show="navOpen" x-transition class="border-t border-white/10 bg-slate-950/95 px-6 py-4 lg:hidden">
                <div class="space-y-2">
                    <a href="{{ route('platform.home') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-900">Home</a>
                    <a href="{{ route('platform.features') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-900">Features</a>
                    <a href="{{ route('platform.pricing') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-900">Pricing</a>
                    <a href="{{ route('platform.demo-login') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-900">Demo Login</a>
                    <a href="{{ route('platform.about') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-900">About</a>
                    <a href="{{ route('platform.contact') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-900">Contact</a>
                    <a href="{{ route('platform.faq') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-900">FAQ</a>
                </div>
            </div>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-white/10 bg-slate-950/70 px-6 py-12 text-slate-400 sm:px-8">
            <div class="mx-auto grid max-w-7xl gap-10 md:grid-cols-3">
                <div>
                    <p class="text-lg font-semibold text-white">MultiGym</p>
                    <p class="mt-3 max-w-md text-sm leading-7">Modern gym management for ambitious clubs. Built for team workflows, secure operations, and growth.</p>
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Explore</p>
                    <ul class="mt-4 space-y-3 text-sm text-slate-400">
                        <li><a href="{{ route('platform.features') }}" class="transition hover:text-white">Features</a></li>
                        <li><a href="{{ route('platform.pricing') }}" class="transition hover:text-white">Pricing</a></li>
                        <li><a href="{{ route('platform.demo-login') }}" class="transition hover:text-white">Demo Login</a></li>
                        <li><a href="{{ route('platform.about') }}" class="transition hover:text-white">About Us</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Company</p>
                    <ul class="mt-4 space-y-3 text-sm text-slate-400">
                        <li><a href="{{ route('platform.about') }}" class="transition hover:text-white">Privacy</a></li>
                        <li><a href="{{ route('platform.faq') }}" class="transition hover:text-white">Terms</a></li>
                        <li><a href="{{ route('platform.contact') }}" class="transition hover:text-white">Support</a></li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 border-t border-white/10 pt-6 text-center text-sm text-slate-500">© {{ date('Y') }} MultiGym. All rights reserved.</div>
        </footer>
    </div>
</body>
</html>
