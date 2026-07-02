<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Overview</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Owner dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Welcome back, {{ auth()->user()->name }}. Your gym is {{ auth()->user()->gym?->name }}.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.4fr_0.6fr]">
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Operations</h2>
                <p class="mt-2 text-sm text-slate-500">Stay on top of your gym team and member roster from one place.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('trainers.index') }}" class="rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Manage trainers</a>
                    <a href="{{ route('members.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Manage members</a>
                </div>
            </div>
            <div class="rounded-[24px] border border-slate-200/70 bg-gradient-to-br from-slate-900 to-blue-700 p-6 text-white shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-blue-100">Current gym</p>
                <h3 class="mt-3 text-2xl font-semibold">{{ auth()->user()->gym?->name ?? 'No gym assigned' }}</h3>
                <p class="mt-2 text-sm text-blue-100">Keep your members engaged with a consistent experience.</p>
            </div>
        </div>
    </div>
</x-app-layout>