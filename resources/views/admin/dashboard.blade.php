<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Overview</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Super admin dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Welcome back, {{ auth()->user()->name }}. Here is a high-level view of your operating network.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total gyms</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ \App\Models\Gym::count() }}</p>
            </div>
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total trainers</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ \App\Models\User::where('role','trainer')->count() }}</p>
            </div>
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total members</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ \App\Models\User::where('role','member')->count() }}</p>
            </div>
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total owners</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ \App\Models\User::where('role','owner')->count() }}</p>
            </div>
        </div>
    </div>
</x-app-layout>