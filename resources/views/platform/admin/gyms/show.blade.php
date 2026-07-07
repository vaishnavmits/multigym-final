@extends('platform.admin.layout')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Gym details</p>
            <h1 class="mt-2 text-3xl font-semibold text-white">{{ $gym->name }}</h1>
        </div>
        <a href="{{ route('platform.gyms') }}" class="rounded-full border border-white/10 px-4 py-2 text-sm font-semibold text-slate-300">Back to gyms</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_0.8fr]">
        <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
            <h2 class="text-xl font-semibold text-white">Profile</h2>
            <dl class="mt-4 space-y-3 text-sm text-slate-300">
                <div class="flex justify-between"><dt class="text-slate-400">Owner</dt><dd class="font-medium text-white">{{ $gym->users->where('role', 'owner')->first()?->name ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Email</dt><dd class="font-medium text-white">{{ $gym->email }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Phone</dt><dd class="font-medium text-white">{{ $gym->phone }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Address</dt><dd class="font-medium text-white">{{ $gym->address }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-400">Status</dt><dd class="font-medium text-white">{{ $gym->status ? 'Active' : 'Suspended' }}</dd></div>
            </dl>
        </div>
        <div class="rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
            <h2 class="text-xl font-semibold text-white">Actions</h2>
            <div class="mt-4 space-y-3">
                <form method="POST" action="{{ route('platform.gyms.toggle-status', $gym) }}">
                    @csrf
                    <button type="submit" class="w-full rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-4 py-2.5 text-sm font-semibold text-slate-950">{{ $gym->status ? 'Suspend' : 'Activate' }}</button>
                </form>
                <a href="{{ route('platform.gyms.edit', $gym) }}" class="block rounded-full border border-white/10 px-4 py-2.5 text-center text-sm font-semibold text-slate-300">Edit</a>
                <form method="POST" action="{{ route('platform.gyms.destroy', $gym) }}" onsubmit="return confirm('Delete this gym?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full rounded-full border border-rose-500/20 px-4 py-2.5 text-sm font-semibold text-rose-200">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
