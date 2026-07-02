<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Select role</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Multi Gym Management System</h1>
            <p class="mt-2 text-sm text-slate-500">Choose a role-specific dashboard to continue.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <a href="{{ url('/admin/dashboard') }}" class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h2 class="text-lg font-semibold text-slate-900">Admin</h2>
                <p class="mt-2 text-sm text-slate-500">Manage the full gym network and core operations.</p>
            </a>
            <a href="{{ url('/owner/dashboard') }}" class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h2 class="text-lg font-semibold text-slate-900">Owner</h2>
                <p class="mt-2 text-sm text-slate-500">Oversee trainers, members, and ownership tasks.</p>
            </a>
            <a href="{{ url('/trainer/dashboard') }}" class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h2 class="text-lg font-semibold text-slate-900">Trainer</h2>
                <p class="mt-2 text-sm text-slate-500">Review member activity and training plans.</p>
            </a>
            <a href="{{ url('/member/dashboard') }}" class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <h2 class="text-lg font-semibold text-slate-900">Member</h2>
                <p class="mt-2 text-sm text-slate-500">Access your personal membership workspace.</p>
            </a>
        </div>
    </div>
</x-app-layout>