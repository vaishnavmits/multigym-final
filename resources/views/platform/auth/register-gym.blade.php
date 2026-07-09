@extends('platform.layout')

@section('content')
<div class="mx-auto max-w-5xl px-6 py-20 lg:px-8">
    <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-slate-950/85 shadow-2xl shadow-slate-950/40">
        <div class="grid gap-0 lg:grid-cols-[0.9fr_1.1fr]">
            <div class="border-b border-white/10 bg-gradient-to-br from-cyan-500/15 to-slate-900/80 p-8 lg:border-b-0 lg:border-r">
                <p class="text-sm uppercase tracking-[0.32em] text-cyan-300">Register your gym</p>
                <h1 class="mt-4 text-3xl font-semibold text-white">Launch your next chapter in a polished onboarding flow.</h1>
                <p class="mt-4 text-sm leading-7 text-slate-400">Create your gym account, confirm your details and begin the journey with a refined experience tailored for modern operators.</p>
                <div class="mt-8 space-y-3">
                    <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300">1. Share your gym details</div>
                    <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300">2. Choose your subscription</div>
                    <div class="rounded-[1.1rem] border border-white/10 bg-slate-900/70 p-4 text-sm text-slate-300">3. Launch your workspace</div>
                </div>
            </div>
            <div class="p-8 lg:p-10">
                <form method="POST" action="{{ route('platform.register.store') }}" class="grid gap-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-4">Choose Your Subscription Plan</label>
                        @if(isset($plan))
                            <div class="mb-6 rounded-[1.8rem] border border-cyan-400/20 bg-cyan-400/10 p-6 text-slate-100">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.32em] text-cyan-200">Selected plan</p>
                                        <h2 class="mt-2 text-2xl font-semibold text-white">{{ $plan->name }}</h2>
                                        <p class="mt-1 text-sm text-slate-300">₹{{ number_format($plan->price, 0) }}/mo · {{ $plan->trial_days }} day trial</p>
                                    </div>
                                    <div class="text-sm text-slate-200 space-y-1">
                                        <p>{{ $plan->member_limit ?? 'Unlimited' }} members</p>
                                        <p>{{ $plan->trainer_limit ?? 'Unlimited' }} trainers</p>
                                        <p>{{ $plan->branch_limit ?? 'Unlimited' }} {{ $plan->branch_limit === 1 ? 'branch' : 'branches' }}</p>
                                    </div>
                                </div>
                                @if($plan->description)
                                    <p class="mt-4 text-sm leading-6 text-slate-300">{{ $plan->description }}</p>
                                @endif
                            </div>
                        @endif
                        <div class="grid gap-3 sm:grid-cols-3 mb-6">
                            @foreach($availablePlans as $availablePlan)
                                @php
                                    $isSelected = (isset($plan) && $plan->id === $availablePlan->id) || old('plan_id') == $availablePlan->id;
                                @endphp
                                <label for="plan_{{ $availablePlan->id }}" class="relative cursor-pointer group block plan-option">
                                    <input id="plan_{{ $availablePlan->id }}" type="radio" name="plan_id" value="{{ $availablePlan->id }}" class="sr-only peer" {{ $isSelected ? 'checked' : '' }} required />
                                    <div class="relative plan-card rounded-xl border-2 p-4 transition-all {{ $isSelected ? 'border-cyan-400 bg-cyan-400/10' : 'border-slate-700 bg-slate-900/50 group-hover:border-slate-600' }} peer-checked:border-cyan-400 peer-checked:bg-cyan-400/10 peer-checked:ring-2 peer-checked:ring-cyan-400/20">
                                        <div class="flex items-start justify-between mb-2">
                                            <div>
                                                <p class="font-semibold text-slate-100">{{ $availablePlan->name }}</p>
                                                <p class="text-xs text-slate-400 mt-1">₹{{ number_format($availablePlan->price, 0) }}/mo</p>
                                            </div>
                                            <span class="hidden items-center justify-center h-5 w-5 rounded-full bg-cyan-400 text-cyan-900 flex-shrink-0 peer-checked:inline-flex">✓</span>
                                        </div>
                                        <div class="text-xs text-slate-400 space-y-1 mt-3 pt-3 border-t border-slate-700">
                                            <div class="flex items-center gap-1">
                                                <span>👥</span>
                                                <span>{{ $availablePlan->member_limit }} members</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span>🏋️</span>
                                                <span>{{ $availablePlan->trainer_limit }} trainers</span>
                                            </div>
                                            <div class="flex items-center gap-1">
                                                <span>🏢</span>
                                                <span>{{ $availablePlan->branch_limit }} {{ $availablePlan->branch_limit === 1 ? 'branch' : 'branches' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('plan_id')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="h-px bg-slate-800"></div>
                    
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Gym Name</label>
                            <input name="gym_name" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('gym_name') border-red-500 @enderror" value="{{ old('gym_name') }}" required />
                            @error('gym_name')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Owner Name</label>
                            <input name="owner_name" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('owner_name') border-red-500 @enderror" value="{{ old('owner_name') }}" required />
                            @error('owner_name')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Email</label>
                            <input name="email" type="email" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('email') border-red-500 @enderror" value="{{ old('email') }}" required />
                            @error('email')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Phone</label>
                            <input name="phone" type="tel" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('phone') border-red-500 @enderror" value="{{ old('phone') }}" required />
                            @error('phone')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300">Address</label>
                        <input name="address" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('address') border-red-500 @enderror" value="{{ old('address') }}" required />
                        @error('address')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="grid gap-6 sm:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">City</label>
                            <input name="city" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('city') border-red-500 @enderror" value="{{ old('city') }}" required />
                            @error('city')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">State</label>
                            <input name="state" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('state') border-red-500 @enderror" value="{{ old('state') }}" required />
                            @error('state')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Country</label>
                            <input name="country" type="text" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('country') border-red-500 @enderror" value="{{ old('country') }}" required />
                            @error('country')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Password</label>
                            <input name="password" type="password" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none @error('password') border-red-500 @enderror" required />
                            @error('password')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300">Confirm Password</label>
                            <input name="password_confirmation" type="password" class="mt-3 w-full rounded-2xl border border-slate-800 bg-slate-900/90 px-4 py-3 text-slate-100 focus:border-cyan-400 focus:outline-none" required />
                        </div>
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-cyan-400 to-sky-500 px-6 py-4 text-sm font-semibold text-slate-950 shadow-lg shadow-cyan-500/20 transition hover:brightness-105">Register Gym</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const planInputs = document.querySelectorAll('input[name="plan_id"]');

        function updateSelection() {
            planInputs.forEach((input) => {
                const card = input.closest('.plan-option')?.querySelector('.plan-card');
                if (! card) return;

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

