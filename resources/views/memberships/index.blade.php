<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Membership Plans</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Membership plans</h1>
                <p class="mt-2 text-sm text-slate-500">Refine pricing and plan availability in a more structured overview.</p>
            </div>
            <a href="{{ route('memberships.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                <svg class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                Add Membership
            </a>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">ID</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Gym</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Name</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Duration</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Price</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Status</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($memberships as $membership)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-4 py-3 text-sm text-slate-700">#{{ $membership->id }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $membership->gym->name ?? '' }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $membership->name }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $membership->duration }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">₹{{ $membership->price }}</td>
                                <td class="px-4 py-3 text-sm">
                                    @if($membership->status)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-600">Active</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('memberships.edit', $membership->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-emerald-200 hover:text-emerald-600">Edit</a>
                                        <form action="{{ route('memberships.destroy', $membership->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this membership plan?')" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-rose-600 transition hover:bg-rose-100">Delete</button>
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