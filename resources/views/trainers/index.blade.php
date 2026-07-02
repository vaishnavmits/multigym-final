<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Trainers</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Trainer roster</h1>
                <p class="mt-2 text-sm text-slate-500">Keep every coach profile and specialization in one polished place.</p>
            </div>
            <a href="{{ route('trainers.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                <svg class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                Add Trainer
            </a>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @if(session('success'))
                <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('credentials'))
                @php($c = session('credentials'))
                <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    <p class="font-semibold">Login details for {{ $c['name'] }} — save these now, they won't be shown again:</p>
                    <p class="mt-1">User ID: <span class="font-mono font-semibold">{{ $c['id'] }}</span> &nbsp;·&nbsp;
                       Email: <span class="font-mono font-semibold">{{ $c['email'] }}</span> &nbsp;·&nbsp;
                       Password: <span class="font-mono font-semibold">{{ $c['password'] }}</span></p>
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">ID</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Gym</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Name</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Email</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Phone</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Specialization</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Status</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($trainers as $trainer)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-4 py-3 text-sm text-slate-700">#{{ $trainer->id }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $trainer->gym->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $trainer->name }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $trainer->email }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $trainer->phone }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $trainer->specialization }}</td>
                                <td class="px-4 py-3 text-sm">
                                    @if($trainer->status)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-600">Active</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('trainers.edit',$trainer->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-emerald-200 hover:text-emerald-600">Edit</a>
                                        <form action="{{ route('trainers.destroy',$trainer->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-rose-600 transition hover:bg-rose-100">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>