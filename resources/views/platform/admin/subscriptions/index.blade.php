@extends('platform.admin.layout')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Subscriptions</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">Platform subscriptions</h1>
    </div>

    <div class="overflow-hidden rounded-[1.4rem] border border-white/10 bg-slate-900/80">
        <table class="min-w-full divide-y divide-white/10 text-sm">
            <thead class="bg-slate-950/60 text-left text-slate-400">
            <tr>
                <th class="px-4 py-3 font-medium">Gym</th>
                <th class="px-4 py-3 font-medium">Plan</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium">Starts</th>
                <th class="px-4 py-3 font-medium">Ends</th>
            </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
            @foreach($subscriptions as $subscription)
                <tr class="text-slate-300">
                    <td class="px-4 py-3 font-medium text-white">{{ $subscription->gym->name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $subscription->plan->name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $subscription->status }}</td>
                    <td class="px-4 py-3">{{ $subscription->starts_at?->format('M d, Y') }}</td>
                    <td class="px-4 py-3">{{ $subscription->ends_at?->format('M d, Y') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
