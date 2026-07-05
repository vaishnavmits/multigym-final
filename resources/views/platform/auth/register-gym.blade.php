@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-5xl px-6 py-20 lg:px-8">
    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/85 shadow-2xl shadow-slate-950/40">
        <div class="grid gap-0 lg:grid-cols-[0.9fr_1.1fr]">
            <div class="border-b border-white/10 bg-gradient-to-br from-cyan-500/15 to-slate-900/80 p-8 lg:border-b-0 lg:border-r">
                <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Register your gym</p>
                <h1 class="mt-4 text-3xl font-semibold text-white">Launch your next chapter in a polished onboarding flow.</h1>
                <p class="mt-4 text-sm leading-7 text-slate-400">Create your gym account, confirm your details and begin the journey with a refined experience tailored for modern operators.</p>
                <div class="mt-8 space-y-3">
                    <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300">1. Share your gym details</div>
                    <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300">2. Choose your plan</div>
                    <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300">3. Launch your workspace</div>
                </div>
            </div>
            <div class="p-8 lg:p-10">
                <form method="POST" action="{{ route('platform.register.store') }}" class="grid gap-6">
                    @csrf
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Gym Name</label>
                            <input name="gym_name" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Owner Name</label>
                            <input name="owner_name" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                    </div>
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Email</label>
                            <input name="email" type="email" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Phone</label>
                            <input name="phone" type="tel" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300">Address</label>
                        <input name="address" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                    </div>
                    <div class="grid gap-6 sm:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">City</label>
                            <input name="city" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">State</label>
                            <input name="state" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Country</label>
                            <input name="country" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                    </div>
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Password</label>
                            <input name="password" type="password" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Confirm Password</label>
                            <input name="password_confirmation" type="password" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Register Gym</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
