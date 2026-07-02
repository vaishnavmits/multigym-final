<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Gyms / Details</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Gym details</h1>
            <p class="mt-2 text-sm text-slate-500">Review the details of the selected gym profile.</p>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $gym->name }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Email</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $gym->email }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Phone</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $gym->phone }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Status</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $gym->status ? 'Active' : 'Inactive' }}</p>
                </div>
            </div>
            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-500">Address</p>
                <p class="mt-1 text-base font-semibold text-slate-900">{{ $gym->address }}</p>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('gyms.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Back</a>
            </div>
        </div>
    </div>
</x-app-layout>