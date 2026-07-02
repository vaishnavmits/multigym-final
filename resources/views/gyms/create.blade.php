<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Gyms / Create</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Create gym</h1>
            <p class="mt-2 text-sm text-slate-500">Add a new gym location with the same backend flow and updated presentation.</p>
        </div>

        <form action="{{ route('gyms.store') }}" method="POST" class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Gym Name</label>
                    <input type="text" name="name" placeholder="Gym Name" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" placeholder="Email" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Phone</label>
                    <input type="text" name="phone" placeholder="Phone" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Address</label>
                    <textarea name="address" placeholder="Address" rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500"></textarea>
                </div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Save Gym</button>
                <a href="{{ route('gyms.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>