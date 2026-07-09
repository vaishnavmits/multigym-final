<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Overview</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Owner dashboard</h1>
            <p class="mt-2 text-sm text-slate-500">Welcome back, {{ auth()->user()->name }}. Your gym is {{ auth()->user()->gym?->name }}.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.4fr_0.6fr]">
            <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Operations</h2>
                <p class="mt-2 text-sm text-slate-500">Stay on top of your gym team and member roster from one place.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('trainers.index') }}" class="rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Manage trainers</a>
                    <a href="{{ route('members.index') }}" class="rounded-2xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Manage members</a>
                </div>
            </div>
            <div class="rounded-[24px] border border-slate-200/70 bg-gradient-to-br from-slate-900 to-blue-700 p-6 text-white shadow-sm">
                <p class="text-sm uppercase tracking-[0.2em] text-blue-100">Current gym</p>
                <h3 class="mt-3 text-2xl font-semibold">{{ auth()->user()->gym?->name ?? 'No gym assigned' }}</h3>
                <p class="mt-2 text-sm text-blue-100">Keep your members engaged with a consistent experience.</p>
            </div>
        </div>

        @php
            $gym = auth()->user()->gym;
            $subscription = $gym ? $gym->subscriptions()->latest()->first() : null;
            $plan = $subscription?->plan;
        @endphp

        @if($subscription && $plan)
        <div class="rounded-[24px] border border-slate-200/70 bg-gradient-to-br from-cyan-50 to-blue-50 p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-600">Your Subscription Plan</p>
                    <h3 class="mt-2 text-2xl font-semibold text-slate-900">{{ $plan->name }}</h3>
                    <p class="mt-1 text-sm text-slate-600">₹{{ number_format($plan->price, 2) }}/month</p>
                </div>
                <div class="rounded-full {{ $subscription->status === 'trial' ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700' }} px-4 py-2 text-xs font-semibold uppercase">
                    {{ ucfirst($subscription->status) }}
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-3">
                <div class="rounded-lg border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase">Members Limit</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ $plan->member_limit }}</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase">Trainers Limit</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ $plan->trainer_limit }}</p>
                </div>
                <div class="rounded-lg border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold text-slate-500 uppercase">Branches Limit</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900">{{ $plan->branch_limit }}</p>
                </div>
            </div>

            <div class="mt-6">
                <h4 class="font-semibold text-slate-900">Available Features</h4>
                <ul class="mt-3 space-y-2">
                    @php
                        $allFeatures = [
                            'member_management' => ['name' => 'Member Management', 'description' => 'Add, edit, and manage gym members'],
                            'attendance' => ['name' => 'Attendance Tracking', 'description' => 'Track member attendance and check-ins'],
                            'basic_payments' => ['name' => 'Payment Management', 'description' => 'Basic payment and billing features'],
                            'reports' => ['name' => 'Reports & Analytics', 'description' => 'Advanced reports and business analytics'],
                            'email_notifications' => ['name' => 'Email Notifications', 'description' => 'Automated email communications'],
                            'whatsapp' => ['name' => 'WhatsApp Integration', 'description' => 'WhatsApp notifications and messaging'],
                        ];
                        $planFeatures = $plan->features ?? [];
                    @endphp
                    @foreach($allFeatures as $featureKey => $featureData)
                        @php
                            $hasFeature = in_array($featureKey, $planFeatures);
                        @endphp
                        <li class="flex items-start gap-3 {{ !$hasFeature ? 'opacity-50' : '' }}">
                            @if($hasFeature)
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-green-100 text-green-600 flex-shrink-0 mt-0.5">✓</span>
                                <div>
                                    <p class="font-medium text-slate-900">{{ $featureData['name'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $featureData['description'] }}</p>
                                </div>
                            @else
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-200 text-slate-400 flex-shrink-0 mt-0.5">—</span>
                                <div>
                                    <p class="font-medium text-slate-600">{{ $featureData['name'] }} <span class="text-xs font-normal text-slate-500">(Upgrade required)</span></p>
                                    <p class="text-xs text-slate-500">{{ $featureData['description'] }}</p>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            @if($subscription->status === 'trial')
                <div class="mt-6 flex gap-3">
                    <div class="flex-1 rounded-lg bg-white p-3 text-center">
                        <p class="text-xs text-slate-600">Trial expires in</p>
                        <p class="mt-1 text-xl font-bold text-slate-900">
                            {{ $subscription->ends_at ? now()->diffInDays($subscription->ends_at, false) : '—' }} days
                        </p>
                    </div>
                    <a href="#upgrade" class="rounded-lg bg-blue-600 px-6 py-3 font-semibold text-white shadow-lg hover:bg-blue-700 transition">Upgrade Plan</a>
                </div>
            @endif
        </div>
        @endif
    </div>
</x-app-layout>