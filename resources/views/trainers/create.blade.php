<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Trainers / Create</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Add trainer</h1>
            <p class="mt-2 text-sm text-slate-500">Create a new trainer account using the existing flow and a more refined form layout.</p>
        </div>

        <form action="{{ route('trainers.store') }}" method="POST" class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-4">
                    @if(auth()->user()->role === 'admin')
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Gym</label>
                            @php
                                $gymOptions = session('demo_mode') ? $gyms->where('email', 'demo@example.com') : $gyms;
                            @endphp
                            <select name="gym_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                                @foreach($gymOptions as $gym)
                                    <option value="{{ $gym->id }}">{{ $gym->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" name="name" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                        <input type="password" name="password" required minlength="6" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Phone</label>
                        <input type="text" name="phone" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Specialization</label>
                        <input type="text" name="specialization" placeholder="Weight Training / Yoga / Cardio" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                        <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Save Trainer</button>
                <a href="{{ route('trainers.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>