@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-6xl px-6 py-20 lg:px-8">
    <div class="grid gap-16 lg:grid-cols-2 lg:items-start">
        <div class="space-y-6">
            <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Get in touch</p>
            <h1 class="text-4xl font-semibold text-white sm:text-5xl">Contact our team to learn more.</h1>
            <p class="text-base leading-8 text-slate-400">Have a question about MultiGym? Send us a message and our team will reply quickly.</p>
            <div class="space-y-5 rounded-[2rem] border border-white/10 bg-slate-950/90 p-8 shadow-2xl shadow-slate-950/30">
                <div>
                    <p class="text-sm uppercase tracking-[0.32em] text-slate-500">Email</p>
                    <a href="mailto:demo@multigym.com" aria-label="Email MultiGym at demo@multigym.com" class="mt-2 inline-flex items-center gap-3 text-lg font-semibold text-white transition hover:text-cyan-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400">
                        <svg class="h-5 w-5 text-white/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l8.5 6L20 8"/><path d="M21 6H3v12h18z"/></svg>
                        <span>demo@multigym.com</span>
                    </a>
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.32em] text-slate-500">Phone</p>
                    <a href="tel:+919744106828" aria-label="Call MultiGym at +91 9744106828" class="mt-2 inline-flex items-center gap-3 text-lg font-semibold text-white transition hover:text-purple-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400">
                        <svg class="h-5 w-5 text-white/80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3 5.18 2 2 0 0 1 5 3h3a2 2 0 0 1 2 1.72c.12 1.09.36 2.14.71 3.13a2 2 0 0 1-.45 2.11L9.91 11.09a16 16 0 0 0 6.9 6.9l1.05-1.05a2 2 0 0 1 2.11-.45c.99.35 2.04.59 3.13.71A2 2 0 0 1 22 16.92z"/></svg>
                        <span>+91 9744106828</span>
                    </a>
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.32em] text-slate-500">WhatsApp</p>
                    <a href="https://wa.me/919744106828?text=Hi%20MultiGym%20Team,%20I%20would%20like%20to%20know%20more%20about%20your%20Gym%20Management%20Platform." target="_blank" rel="noopener noreferrer" aria-label="Message MultiGym on WhatsApp" class="mt-2 inline-flex items-center gap-3 text-lg font-semibold text-emerald-300 transition hover:text-emerald-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <svg class="h-5 w-5 text-emerald-300" viewBox="0 0 24 24" fill="currentColor"><path d="M20.52 3.48A11.9 11.9 0 0 0 12 0C5.37 0 0 5.37 0 12c0 2.11.55 4.09 1.6 5.86L0 24l6.43-1.6A11.93 11.93 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.2-1.24-6.2-3.48-8.52zM12 21.6c-1.58 0-3.12-.39-4.46-1.13l-.32-.18-3.82.95.98-3.72-.21-.34A9.6 9.6 0 0 1 2.4 12c0-5.31 4.29-9.6 9.6-9.6 2.56 0 4.96.99 6.78 2.79A9.55 9.55 0 0 1 21.6 12c0 5.31-4.29 9.6-9.6 9.6z"/></svg>
                        <span>Message on WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-8 shadow-2xl shadow-slate-950/30">
            <div class="space-y-6">
                <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Quick actions</p>
                <p class="text-lg font-semibold text-white">Reach us in one click</p>

                <div class="mt-4 grid gap-3 sm:grid-cols-3">
                    <a href="{{ route('platform.demo-login') }}" aria-label="Try demo login" class="inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-cyan-500 to-cyan-600 px-4 py-3 text-sm font-semibold text-slate-950 transition transform hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400">
                        <svg class="h-4 w-4 text-white/90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        <span>Try Demo</span>
                    </a>

                    <a href="tel:+919744106828" aria-label="Call MultiGym" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-white transition transform hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400">
                        <svg class="h-4 w-4 text-white/85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3 5.18 2 2 0 0 1 5 3h3a2 2 0 0 1 2 1.72c.12 1.09.36 2.14.71 3.13a2 2 0 0 1-.45 2.11L9.91 11.09a16 16 0 0 0 6.9 6.9l1.05-1.05a2 2 0 0 1 2.11-.45c.99.35 2.04.59 3.13.71A2 2 0 0 1 22 16.92z"/></svg>
                        <span>Call Us</span>
                    </a>

                    <a href="https://wa.me/919744106828?text=Hi%20MultiGym%20Team,%20I%20would%20like%20to%20know%20more%20about%20your%20Gym%20Management%20Platform." target="_blank" rel="noopener noreferrer" aria-label="Message MultiGym on WhatsApp" class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-600/10 border border-emerald-600/20 px-4 py-3 text-sm font-semibold text-emerald-300 transition transform hover:-translate-y-0.5 hover:shadow-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                        <svg class="h-4 w-4 text-emerald-300" viewBox="0 0 24 24" fill="currentColor"><path d="M20.52 3.48A11.9 11.9 0 0 0 12 0C5.37 0 0 5.37 0 12c0 2.11.55 4.09 1.6 5.86L0 24l6.43-1.6A11.93 11.93 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.2-1.24-6.2-3.48-8.52zM12 21.6c-1.58 0-3.12-.39-4.46-1.13l-.32-.18-3.82.95.98-3.72-.21-.34A9.6 9.6 0 0 1 2.4 12c0-5.31 4.29-9.6 9.6-9.6 2.56 0 4.96.99 6.78 2.79A9.55 9.55 0 0 1 21.6 12c0 5.31-4.29 9.6-9.6 9.6z"/></svg>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-20 rounded-[2rem] border border-white/10 bg-slate-950/90 p-8 shadow-2xl shadow-slate-950/30">
        <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Office location</p>
        <div class="mt-6 h-72 rounded-3xl bg-slate-900/90 p-6 text-slate-400">
            <div class="h-full rounded-3xl bg-slate-950/80 p-6">Google Map Placeholder</div>
        </div>
    </div>
</div>
@endsection
