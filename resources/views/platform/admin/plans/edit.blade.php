@extends('platform.admin.layout')

@section('content')
<div class="max-w-4xl rounded-[1.4rem] border border-white/10 bg-slate-900/80 p-6">
    <div class="mb-6">
        <p class="text-sm uppercase tracking-[0.3em] text-cyan-300">Edit plan</p>
        <h1 class="mt-2 text-3xl font-semibold text-white">{{ $plan->name }}</h1>
    </div>

    <form method="POST" action="{{ route('platform.plans.update', $plan) }}" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-slate-300">Plan Name</label>
                <input name="name" value="{{ old('name', $plan->name) }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Price</label>
                <input name="price" type="number" step="0.01" value="{{ old('price', $plan->price) }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Billing Interval</label>
                <input name="billing_interval" type="number" value="{{ old('billing_interval', $plan->billing_interval) }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Interval Unit</label>
                <input name="interval_unit" value="{{ old('interval_unit', $plan->interval_unit) }}" required class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Gym Limit</label>
                <input name="gym_limit" type="number" value="{{ old('gym_limit', $plan->gym_limit ?? 1) }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Member Limit</label>
                <input name="member_limit" type="number" value="{{ old('member_limit', $plan->member_limit ?? 100) }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Trainer Limit</label>
                <input name="trainer_limit" type="number" value="{{ old('trainer_limit', $plan->trainer_limit ?? 10) }}" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100" />
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-300">Status</label>
                <select name="is_active" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100">
                    <option value="1" @selected($plan->is_active)>Active</option>
                    <option value="0" @selected(!$plan->is_active)>Inactive</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-300">Features</label>
                <textarea name="features" rows="3" class="mt-2 w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-slate-100">{{ old('features', implode($plan->features ?? [], PHP_EOL)) }}</textarea>
            </div>
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-5 py-2.5 text-sm font-semibold text-slate-950">Update plan</button>
            <a href="{{ route('platform.plans') }}" class="rounded-full border border-white/10 px-5 py-2.5 text-sm font-semibold text-slate-300">Cancel</a>
        </div>
    </form>
</div>
@endsection
