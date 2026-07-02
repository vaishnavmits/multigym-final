<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Owners</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Owner directory</h1>
                <p class="mt-2 text-sm text-slate-500">Manage each gym owner and their assigned locations.</p>
            </div>
            <a href="{{ route('owners.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                <svg class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                Add Owner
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
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Name</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Email</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Gym</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($owners as $owner)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-4 py-3 text-sm text-slate-700">#{{ $owner->id }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $owner->name }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $owner->email }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $owner->gym->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('owners.show',$owner->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-blue-200 hover:text-blue-600">View</a>
                                        <a href="{{ route('owners.edit',$owner->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-emerald-200 hover:text-emerald-600">Edit</a>
                                        <form action="{{ route('owners.destroy', $owner->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this owner?')" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-rose-600 transition hover:bg-rose-100">Delete</button>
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