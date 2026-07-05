@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-6xl px-6 py-20 lg:px-8">
    <div class="grid gap-16 lg:grid-cols-2 lg:items-start">
        <div class="space-y-6">
            <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Get in touch</p>
            <h1 class="text-4xl font-semibold text-white sm:text-5xl">Contact our team to learn more.</h1>
            <p class="text-base leading-8 text-slate-400">Have a question about MultiGym SaaS? Send us a message and our team will reply quickly.</p>
            <div class="space-y-5 rounded-[2rem] border border-white/10 bg-slate-950/90 p-8 shadow-2xl shadow-slate-950/30">
                <div>
                    <p class="text-sm uppercase tracking-[0.32em] text-slate-500">Email</p>
                    <p class="mt-2 text-lg font-semibold text-white">support@multigym.com</p>
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.32em] text-slate-500">Phone</p>
                    <p class="mt-2 text-lg font-semibold text-white">+1 (800) 555-0147</p>
                </div>
                <div>
                    <p class="text-sm uppercase tracking-[0.32em] text-slate-500">Address</p>
                    <p class="mt-2 text-lg font-semibold text-white">123 Fitness Ave, Suite 400, San Francisco, CA</p>
                </div>
            </div>
        </div>
        <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-8 shadow-2xl shadow-slate-950/30">
            <form class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-300">Name</label>
                    <input type="text" class="mt-3 w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" placeholder="Your name" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300">Email</label>
                    <input type="email" class="mt-3 w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" placeholder="you@example.com" />
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300">Message</label>
                    <textarea rows="5" class="mt-3 w-full rounded-3xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" placeholder="Tell us about your gym needs"></textarea>
                </div>
                <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Send Message</button>
            </form>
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
