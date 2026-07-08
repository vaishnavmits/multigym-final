<x-guest-layout>
    <div class="mx-auto w-full max-w-md rounded-[28px] border border-white/10 bg-[#0F172A]/75 p-8 shadow-[0_35px_80px_rgba(15,23,42,0.45)] backdrop-blur-xl sm:p-10">
        <div class="space-y-5 text-center">
            <h1 class="text-3xl font-semibold text-white">Welcome back</h1>
            <p class="text-sm leading-6 text-slate-400">Sign in to continue to your workspace.</p>
        </div>

        <x-auth-session-status class="mt-6" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
            @csrf

            <div class="space-y-4">
                <label class="block text-sm font-medium text-slate-300" for="email">Email address</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 12a4 4 0 11-8 0 4 4 0 018 0z" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <input id="email" name="email" type="email" autocomplete="email" required autofocus value="{{ old('email') }}" class="w-full rounded-[24px] border border-slate-700 bg-slate-950/85 px-4 py-4 pl-12 text-sm text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20" aria-label="Email address" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-400" />
            </div>

            <div class="space-y-4">
                <label class="block text-sm font-medium text-slate-300" for="password">Password</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-[24px] border border-slate-700 bg-slate-950/85 px-4 py-4 pl-12 text-sm text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20" aria-label="Password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-400" />
            </div>

            <div class="flex items-center justify-between text-sm text-slate-300">
                <label class="inline-flex items-center gap-3 rounded-full border border-slate-800 bg-slate-950/75 px-4 py-3 transition hover:border-cyan-400/50">
                    <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-cyan-400 focus:ring-cyan-400" />
                    <span>Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="font-medium text-cyan-300 transition hover:text-white hover:underline">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-[24px] bg-gradient-to-r from-blue-500 via-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-[0_18px_50px_rgba(56,189,248,0.25)] transition duration-300 hover:-translate-y-0.5 hover:shadow-[0_24px_60px_rgba(56,189,248,0.3)] focus:outline-none focus:ring-2 focus:ring-cyan-400/50">
                Log in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-400">Don’t have an account? <a href="{{ route('platform.register') }}" class="font-semibold text-cyan-300 transition hover:text-white">Create account</a></p>
    </div>
</x-guest-layout>
