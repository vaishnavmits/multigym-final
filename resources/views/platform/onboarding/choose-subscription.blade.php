@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-4xl px-6 py-20 lg:px-8">
    <div class="rounded-[2rem] border border-white/10 bg-slate-950/90 p-10 shadow-2xl shadow-slate-950/40">
        <div class="space-y-4 text-center">
            <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Choose your plan</p>
            <h1 class="text-4xl font-semibold text-white">Select the subscription that fits your gym.</h1>
            <p class="text-base leading-8 text-slate-400">Start your 14-day free trial with any plan. Upgrade, downgrade, or cancel anytime.</p>
        </div>

        <form method="POST" action="{{ route('platform.choose-subscription.store') }}" class="mt-10 space-y-6">
            @csrf
            <div class="grid gap-6 lg:grid-cols-3">
                @forelse($plans as $plan)
                    <label class="group cursor-pointer rounded-[2rem] border border-white/10 bg-slate-900/90 p-6 shadow-2xl shadow-slate-950/30 transition hover:border-cyan-400 plan-option">
                        <input type="radio" name="plan_id" value="{{ $plan->id }}" class="peer sr-only" required />
                        <div class="space-y-4 rounded-[1.8rem] border border-transparent p-4 transition plan-card peer-checked:border-cyan-400 peer-checked:bg-cyan-400/10 peer-checked:ring-2 peer-checked:ring-cyan-400/20">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-lg font-semibold text-white">{{ $plan->name }}</p>
                                    <p class="mt-2 text-sm text-slate-400">₹{{ number_format($plan->price, 2) }}/month</p>
                                </div>
                                <span class="hidden items-center justify-center h-5 w-5 rounded-full bg-cyan-400 text-cyan-900 flex-shrink-0 peer-checked:inline-flex">✓</span>
                                @if($plan->slug === 'professional')
                                    <span class="rounded-full bg-cyan-500/15 px-3 py-2 text-xs font-semibold uppercase tracking-[0.24em] text-cyan-200">Recommended</span>
                                @endif
                            </div>
                            <p class="text-sm leading-7 text-slate-400">{{ $plan->description }}</p>
                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div class="flex items-center gap-2 text-slate-300">
                                    <span>👥</span>
                                    <span>{{ $plan->member_limit ?? 'Unlimited' }} Members</span>
                                </div>
                                <div class="flex items-center gap-2 text-slate-300">
                                    <span>🏋️</span>
                                    <span>{{ $plan->trainer_limit ?? 'Unlimited' }} Trainers</span>
                                </div>
                                <div class="flex items-center gap-2 text-slate-300">
                                    <span>🏢</span>
                                    <span>{{ $plan->branch_limit ?? 'Unlimited' }} Branches</span>
                                </div>
                                <div class="flex items-center gap-2 text-slate-300">
                                    <span>⏰</span>
                                    <span>{{ $plan->trial_days }} day trial</span>
                                </div>
                            </div>
                        </div>
                    </label>
                @empty
                    <div class="col-span-3 rounded-[2rem] border border-dashed border-white/10 bg-slate-900/50 p-10 text-center">
                        <p class="text-slate-400">No plans available at the moment.</p>
                    </div>
                @endforelse
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Continue to Registration</button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const planInputs = document.querySelectorAll('input[name="plan_id"]');

        function updateSelection() {
            planInputs.forEach((input) => {
                const card = input.closest('.plan-option')?.querySelector('.plan-card');
                if (!card) return;

                if (input.checked) {
                    card.classList.add('border-cyan-400', 'bg-cyan-400/10', 'ring-2', 'ring-cyan-400/20');
                } else {
                    card.classList.remove('border-cyan-400', 'bg-cyan-400/10', 'ring-2', 'ring-cyan-400/20');
                }
            });
        }

        planInputs.forEach((input) => {
            input.addEventListener('change', updateSelection);
        });

        updateSelection();
    });
</script>
@endpush
@endsection

