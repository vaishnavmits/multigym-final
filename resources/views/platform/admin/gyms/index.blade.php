@extends('platform.admin.layout')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Gym management</p>
            <h1 class="mt-2 text-3xl font-semibold text-white">Gyms</h1>
        </div>
        <a href="{{ route('platform.gyms.create') }}" class="rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-4 py-2 text-sm font-semibold text-slate-950">Create gym</a>
    </div>

    <div class="overflow-hidden rounded-[1.4rem] border border-white/10 bg-slate-900/80">
        <table class="min-w-full divide-y divide-white/10 text-sm">
            <thead class="bg-slate-950/60 text-left text-slate-400">
            <tr>
                <th class="px-4 py-3 font-medium">Gym Name</th>
                <th class="px-4 py-3 font-medium">Owner</th>
                <th class="px-4 py-3 font-medium">Email</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium">Plan</th>
                <th class="px-4 py-3 font-medium">Actions</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
            @foreach($gyms as $gym)
                <tr class="text-slate-300">
                    <td class="px-4 py-3 font-medium text-white">{{ $gym->name }}</td>
                    <td class="px-4 py-3">{{ $gym->users->where('role', 'owner')->first()?->name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $gym->email }}</td>
                    <td class="px-4 py-3"><span class="rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-cyan-100">{{ $gym->status ? 'Active' : 'Suspended' }}</span></td>
                    <td class="px-4 py-3">{{ $gym->subscriptions->first()?->plan->name ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('platform.gyms.show', $gym) }}" class="rounded-full border border-white/10 px-3 py-1 text-xs text-slate-300 hover:bg-slate-800">View</a>
                            <form method="POST" action="{{ route('platform.gyms.toggle-status', $gym) }}">
                                @csrf
                                <button type="submit" class="rounded-full border border-cyan-400/20 px-3 py-1 text-xs text-cyan-100 hover:bg-cyan-400/10">{{ $gym->status ? 'Suspend' : 'Activate' }}</button>
                            </form>
                            <a href="{{ route('platform.gyms.edit', $gym) }}" class="rounded-full border border-white/10 px-3 py-1 text-xs text-slate-300 hover:bg-slate-800">Edit</a>
                            <form method="POST" action="{{ route('platform.gyms.destroy', $gym) }}" onsubmit="return confirm('Delete this gym?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-full border border-rose-500/20 px-3 py-1 text-xs text-rose-200 hover:bg-rose-500/10">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
