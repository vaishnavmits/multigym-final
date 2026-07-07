@extends('platform.admin.layout')

@section('content')
<div class="max-w-4xl rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
    <div class="mb-6">
        <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Create plan</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">Add a subscription plan</h1>
    </div>

    <form method="POST" action="{{ route('platform.plans.store') }}" class="space-y-6">
        @csrf
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-300">Plan Name</label>
                <input name="name" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Price</label>
                <input name="price" type="number" step="0.01" value="0" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Billing Interval</label>
                <input name="billing_interval" type="number" value="30" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Interval Unit</label>
                <input name="interval_unit" value="days" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Gym Limit</label>
                <input name="gym_limit" type="number" value="1" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Member Limit</label>
                <input name="member_limit" type="number" value="100" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Trainer Limit</label>
                <input name="trainer_limit" type="number" value="10" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Status</label>
                <select name="is_active" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100">
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-300">Features</label>
                <textarea name="features[]" rows="3" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100"></textarea>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-5 py-2.5 text-sm font-semibold text-slate-950">Save plan</button>
            <a href="{{ route('platform.plans') }}" class="rounded-full border border-white/10 px-5 py-2.5 text-sm font-semibold text-slate-300">Cancel</a>
        </div>
    </form>
</div>
@endsection
