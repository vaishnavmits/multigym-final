@extends('platform.admin.layout')

@section('content')
<div class="max-w-4xl rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
    <div class="mb-6">
        <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Create gym</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">Add a new gym</h1>
    </div>

    <form method="POST" action="{{ route('platform.gyms.store') }}" class="space-y-6">
        @csrf
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-300">Gym Name</label>
                <input name="name" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Owner</label>
                <select name="owner_id" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100">
                    <option value="">Select owner</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Email</label>
                <input name="email" type="email" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Phone</label>
                <input name="phone" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-300">Address</label>
                <textarea name="address" rows="3" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Status</label>
                <select name="status" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100">
                    <option value="1">Active</option>
                    <option value="0">Suspended</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Subscription Plan</label>
                <select name="plan_id" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100">
                    <option value="">No plan</option>
                    @foreach($plans as $plan)
                        <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-5 py-2.5 text-sm font-semibold text-slate-950">Save gym</button>
            <a href="{{ route('platform.gyms') }}" class="rounded-full border border-white/10 px-5 py-2.5 text-sm font-semibold text-slate-300">Cancel</a>
        </div>
    </form>
</div>
@endsection
