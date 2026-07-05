@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-6xl px-6 py-20 lg:px-8">
    <div class="grid gap-16 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
        <div class="space-y-6">
            <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">About MultiGym</p>
            <h1 class="text-4xl font-semibold text-white sm:text-5xl">A SaaS platform built for modern gym operators.</h1>
            <p class="text-base leading-8 text-slate-400">MultiGym brings fitness operations, team collaboration, and performance analytics into one modern software experience.</p>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-3xl bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/30">
                    <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Mission</p>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Empower gym teams to run safer, faster and smarter with one cloud-native management system.</p>
                </div>
                <div class="rounded-3xl bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/30">
                    <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Vision</p>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Deliver a scalable gym platform that supports ambitious studios, multi-branch brands and global fitness communities.</p>
                </div>
            </div>
        </div>
        <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-10 shadow-2xl shadow-slate-950/40">
            <div class="space-y-6">
                <div class="rounded-3xl bg-slate-900/90 p-6">
                    <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Why choose us</p>
                    <ul class="mt-4 space-y-4 text-sm text-slate-300">
                        <li>Modern UX built for fitness teams</li>
                        <li>Tenant-safe workflows for every gym</li>
                        <li>Transparent cloud infrastructure</li>
                        <li>Future-ready subscription platform</li>
                    </ul>
                </div>
                <div class="rounded-3xl bg-slate-900/90 p-6">
                    <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Technology</p>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Built on Laravel, Tailwind CSS and Alpine.js for unmatched performance, security and speed.</p>
                </div>
                <div class="rounded-3xl bg-slate-900/90 p-6">
                    <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Cloud Infrastructure</p>
                    <p class="mt-3 text-sm leading-7 text-slate-300">Designed for scaling gym operations securely with role-based access and tenant isolation.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
