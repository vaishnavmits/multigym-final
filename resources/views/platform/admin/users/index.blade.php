@extends('platform.admin.layout')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Users</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">Platform users</h1>
    </div>

    <div class="overflow-hidden rounded-[1.4rem] border border-white/10 bg-slate-900/80">
        <table class="min-w-full divide-y divide-white/10 text-sm">
            <thead class="bg-slate-950/60 text-left text-slate-400">
            <tr>
                <th class="px-4 py-3 font-medium">Name</th>
                <th class="px-4 py-3 font-medium">Email</th>
                <th class="px-4 py-3 font-medium">Role</th>
                <th class="px-4 py-3 font-medium">Gym</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
            @foreach($users as $user)
                <tr class="text-slate-300">
                    <td class="px-4 py-3 font-medium text-white">{{ $user->name }}</td>
                    <td class="px-4 py-3">{{ $user->email }}</td>
                    <td class="px-4 py-3">{{ $user->role }}</td>
                    <td class="px-4 py-3">{{ $user->gym?->name ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
