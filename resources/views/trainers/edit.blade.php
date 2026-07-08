<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Trainers / Edit</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit trainer</h1>
            <p class="mt-2 text-sm text-slate-500">Update trainer profile details with the same route and field names.</p>
        </div>

        <form action="{{ route('trainers.update',$trainer->id) }}" method="POST" class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Gym</label>
                        @php
                            $gymOptions = session('demo_mode') ? $gyms->where('email', 'demo@example.com') : $gyms;
                        @endphp
                        <select name="gym_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                            @foreach($gymOptions as $gym)
                                <option value="{{ $gym->id }}" @selected($trainer->gym_id == $gym->id)>{{ $gym->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" name="name" value="{{ $trainer->name }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" value="{{ $trainer->email }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Phone</label>
                        <input type="text" name="phone" value="{{ $trainer->phone }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Specialization</label>
                        <input type="text" name="specialization" value="{{ $trainer->specialization }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                        <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                            <option value="1" {{ $trainer->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$trainer->status ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Update Trainer</button>
                <a href="{{ route('trainers.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>