<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-purple-600 to-blue-600">
                <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <p class="mt-4 text-sm font-semibold uppercase tracking-[0.25em] text-purple-600">Super Admin Portal</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">System Administration</h1>
            <p class="mt-2 text-sm text-slate-500">Sign in to manage gyms, subscriptions, payments, and system settings.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('admin.login.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Admin Email')" />
                <x-text-input id="email" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-3 py-3 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-500" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1 block w-full rounded-2xl border-slate-200 bg-slate-50 px-3 py-3 text-sm shadow-sm focus:border-purple-500 focus:ring-purple-500" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-purple-600 shadow-sm focus:border-purple-500 focus:ring-purple-500" name="remember">
                    <span class="ms-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
                </label>
                @if (Route::has('password.request'))
                    <a class="text-sm font-medium text-purple-600 hover:text-purple-700" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a class="text-sm font-medium text-slate-600 hover:text-slate-900" href="/">{{ __('Back to home') }}</a>
                <x-primary-button class="rounded-2xl bg-gradient-to-r from-purple-600 to-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-purple-600/20 hover:shadow-lg hover:shadow-purple-600/30">
                    {{ __('Sign in as Admin') }}
                </x-primary-button>
            </div>
        </form>

        <div class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">
            <p class="font-semibold">⚠️ Super Admin Access Only</p>
            <p class="mt-1">This portal is restricted to system administrators. Unauthorized access attempts are logged.</p>
        </div>
    </div>
</x-guest-layout>
