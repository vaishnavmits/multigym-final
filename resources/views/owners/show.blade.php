<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Owners / Details</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Owner details</h1>
            <p class="mt-2 text-sm text-slate-500">Review the selected owner profile and assigned gym.</p>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $owner->name }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Email</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $owner->email }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Assigned Gym</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ optional($owner->gym)->name ?? 'Not assigned' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Role</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ ucfirst($owner->role) }}</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('owners.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Back</a>
                <a href="{{ route('owners.edit', $owner->id) }}" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Edit Owner</a>
            </div>
        </div>
    </div>
</x-app-layout>
