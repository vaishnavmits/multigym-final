@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-7xl px-6 py-20 lg:px-8">
    <div class="space-y-6 text-center">
        <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">All-in-one fitness management</p>
        <h1 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">Everything your gym needs to run, retain, and grow.</h1>
        <p class="mx-auto max-w-2xl text-base leading-8 text-slate-400">MultiGym brings every member, trainer, attendance, payment and report workflow into one easy-to-use SaaS platform.</p>
    </div>

    <div class="mt-16 grid gap-8 md:grid-cols-2 xl:grid-cols-3">
        @php $features = [
            ['title'=>'Member Management','desc'=>'Full member lifecycle tracking from onboarding to membership expiration.','bg'=>'from-cyan-500 to-sky-500'],
            ['title'=>'Trainer Management','desc'=>'Manage trainer profiles, schedules, and assignments with built-in team workflows.','bg'=>'from-slate-700 to-slate-900'],
            ['title'=>'Attendance','desc'=>'Track check-ins, attendance history, and daily gym activity in one place.','bg'=>'from-violet-500 to-indigo-500'],
            ['title'=>'QR Check-in','desc'=>'Fast member check-in using QR scan workflows for modern gym operations.','bg'=>'from-emerald-500 to-teal-500'],
            ['title'=>'Workout Plans','desc'=>'Create, assign and monitor member workout plans with trainer collaboration.','bg'=>'from-blue-500 to-cyan-500'],
            ['title'=>'Diet Plans','desc'=>'Support nutrition workflows with diet plan tracking and personalization.','bg'=>'from-rose-500 to-fuchsia-500'],
            ['title'=>'Payments','desc'=>'Capture payments, invoices and revenue summaries without complicated systems.','bg'=>'from-slate-500 to-slate-700'],
            ['title'=>'Reports','desc'=>'Build rich operational reports for membership, revenue and attendance.','bg'=>'from-amber-500 to-orange-500'],
            ['title'=>'Branch Management','desc'=>'Run multiple locations from a single dashboard with branch controls.','bg'=>'from-cyan-600 to-blue-600'],
            ['title'=>'Inventory','desc'=>'Manage equipment, supplies, and inventory across every gym location.','bg'=>'from-slate-600 to-slate-800'],
            ['title'=>'Notifications','desc'=>'Notify teams and members with built-in alerts and announcements.','bg'=>'from-purple-500 to-indigo-500'],
            ['title'=>'Cloud Backup','desc'=>'Secure cloud storage and disaster recovery for your gym data.','bg'=>'from-sky-500 to-cyan-500'],
            ['title'=>'Role Based Access','desc'=>'Control permissions and access for owners, managers, trainers, and members.','bg'=>'from-emerald-500 to-lime-500'],
            ['title'=>'Mobile Ready','desc'=>'Responsive SaaS experience that works on mobile, tablet, and desktop.','bg'=>'from-pink-500 to-rose-500'],
        ]; @endphp

        @foreach($features as $feature)
            <div class="rounded-[2rem] border border-white/10 bg-slate-950/75 p-8 shadow-2xl shadow-slate-950/40 ring-1 ring-white/5">
                <div class="inline-flex rounded-3xl bg-slate-900/80 px-4 py-3 text-sm font-semibold text-slate-100">{{ substr($feature['title'], 0, 2) }}</div>
                <h3 class="mt-6 text-xl font-semibold text-white">{{ $feature['title'] }}</h3>
                <p class="mt-3 text-sm leading-7 text-slate-400">{{ $feature['desc'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
