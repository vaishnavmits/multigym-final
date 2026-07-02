<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/80 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur-xl lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.24em] text-blue-600">Operations overview</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Welcome back, {{ auth()->user()->name }}</h1>
                <p class="mt-2 max-w-2xl text-sm text-slate-500">A polished command center for your gyms, members, payments, and performance insights.</p>
            </div>
            <div class="rounded-2xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-700">
                <p class="font-semibold">Today</p>
                <p class="mt-1">{{ now()->format('D, M d, Y') }}</p>
            </div>
        </div>

        @if($role === 'admin')
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @php $stats = [['label' => 'Total Gyms', 'value' => $totalGyms ?? 0, 'icon' => 'building', 'tone' => 'from-blue-500 to-cyan-400'], ['label' => 'Total Owners', 'value' => $totalOwners ?? 0, 'icon' => 'users', 'tone' => 'from-emerald-500 to-lime-400'], ['label' => 'Total Trainers', 'value' => $totalTrainers ?? 0, 'icon' => 'sparkles', 'tone' => 'from-violet-500 to-fuchsia-400'], ['label' => 'Total Members', 'value' => $totalMembers ?? 0, 'icon' => 'user-group', 'tone' => 'from-amber-500 to-orange-400']]; @endphp
                @foreach($stats as $stat)
                    <div class="rounded-[24px] border border-slate-200/70 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
                                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
                            </div>
                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br {{ $stat['tone'] }} text-white">
                                @switch($stat['icon'])
                                    @case('building')<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21V7l8-3 8 3v14M4 10h16M8 14h2m4 0h2"/></svg>@break
                                    @case('users')<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19a3 3 0 0 0-2.9-2H10.9A3 3 0 0 0 8 19m8 0v-1a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3v1m8 0h2m-2 0H6m8-10a3 3 0 1 0-6 0 3 3 0 0 0 6 0Zm6 5a2 2 0 1 0-4 0 2 2 0 0 0 4 0Z"/></svg>@break
                                    @case('sparkles')<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m5 14 2.6-5.2a1 1 0 0 1 1.8 0L12 14l4.6-5.2a1 1 0 0 1 1.8 0L21 14l-4 2.8a1 1 0 0 1-1.4-.4L15 13l-2.3 3.4a1 1 0 0 1-1.7 0L9 13l-1.2 3.4a1 1 0 0 1-1.4.4L3 14Z"/></svg>@break
                                    @default<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 19a3 3 0 0 0-3-3h-2a3 3 0 0 0-3 3m8 0v-1a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v1m8 0h2m-2 0H6m8-10a3 3 0 1 0-6 0 3 3 0 0 0 6 0Z"/></svg>@endswitch
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid gap-6 lg:grid-cols-[1.6fr_0.9fr]">
                <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Revenue snapshot</p>
                            <p class="text-sm text-slate-500">Stable growth across the month</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-600">+12.4%</span>
                    </div>
                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Today</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">₹{{ number_format($todayRevenue ?? 0, 2) }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Monthly</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">₹{{ number_format($monthlyRevenue ?? 0, 2) }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm text-slate-500">Total</p>
                            <p class="mt-2 text-2xl font-semibold text-slate-900">₹{{ number_format($totalRevenue ?? 0, 2) }}</p>
                        </div>
                    </div>
                </div>
                <div class="rounded-[28px] border border-slate-200/70 bg-slate-950 p-6 text-white shadow-sm">
                    <p class="text-sm text-slate-400">Membership health</p>
                    <p class="mt-3 text-3xl font-semibold">{{ $totalMemberships ?? 0 }} plans</p>
                    <p class="mt-2 text-sm text-slate-400">Attendance today: {{ $todayAttendance ?? 0 }}</p>
                    <div class="mt-5 h-24 rounded-2xl bg-gradient-to-r from-blue-500 to-cyan-400" aria-hidden="true"></div>
                </div>
            </div>

            <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-lg font-semibold text-slate-900">Expiring memberships</p>
                        <p class="text-sm text-slate-500">Next 7 days</p>
                    </div>
                    <span class="rounded-full bg-rose-50 px-3 py-1 text-sm font-medium text-rose-600">Alert</span>
                </div>

                @if(isset($expiringMembers) && $expiringMembers->count())
                    <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Member</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Expiry date</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Days left</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($expiringMembers as $member)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-slate-700">{{ $member->name }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-700">{{ $member->expiry_date }}</td>
                                        <td class="px-4 py-3 text-sm font-semibold text-rose-600">{{ $member->days_left ?? 0 }} days</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="mt-4 text-sm text-emerald-600">No memberships expiring within 7 days.</p>
                @endif
            </div>
        @endif

        @if($role === 'owner')
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach([['label' => 'Total Members', 'value' => $totalMembers ?? 0, 'tone' => 'from-emerald-500 to-lime-400'], ['label' => 'Total Trainers', 'value' => $totalTrainers ?? 0, 'tone' => 'from-violet-500 to-fuchsia-400'], ['label' => 'Attendance', 'value' => $todayAttendance ?? 0, 'tone' => 'from-blue-500 to-cyan-400'], ['label' => 'Revenue', 'value' => '₹'.number_format($totalRevenue ?? 0, 2), 'tone' => 'from-rose-500 to-orange-400']] as $stat)
                    <div class="rounded-[24px] border border-slate-200/70 bg-white p-5 shadow-sm">
                        <p class="text-sm text-slate-500">{{ $stat['label'] }}</p>
                        <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        @if($role === 'trainer')
            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Attendance</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $todayAttendance ?? 0 }}</p>
                </div>
                <div class="rounded-[24px] border border-slate-200/70 bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Workout plans</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $totalWorkoutPlans ?? 0 }}</p>
                </div>
            </div>
        @endif

        @if($role === 'member')
            <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
                <h2 class="text-2xl font-semibold text-slate-900">Welcome {{ $user->name ?? auth()->user()->name }}</h2>
                @if($memberProfile)
                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        <div class="rounded-2xl bg-slate-50 p-4"><p class="text-sm text-slate-500">Name</p><p class="mt-1 font-semibold text-slate-900">{{ $memberProfile->name }}</p></div>
                        <div class="rounded-2xl bg-slate-50 p-4"><p class="text-sm text-slate-500">Email</p><p class="mt-1 font-semibold text-slate-900">{{ $memberProfile->email }}</p></div>
                        <div class="rounded-2xl bg-slate-50 p-4"><p class="text-sm text-slate-500">Phone</p><p class="mt-1 font-semibold text-slate-900">{{ $memberProfile->phone }}</p></div>
                        <div class="rounded-2xl bg-slate-50 p-4"><p class="text-sm text-slate-500">Expiry</p><p class="mt-1 font-semibold text-slate-900">{{ $memberProfile->expiry_date }}</p></div>
                    </div>
                @else
                    <p class="mt-4 text-sm text-slate-500">No member profile linked to this account.</p>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>