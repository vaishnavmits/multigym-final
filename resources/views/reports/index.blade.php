<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Reports</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Business reports</h1>
                <p class="mt-2 text-sm text-slate-500">A concise overview of current member, revenue, and attendance performance.</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach([['label' => 'Total Members', 'value' => $totalMembers, 'tone' => 'from-blue-500 to-cyan-400'], ['label' => 'Active Members', 'value' => $activeMembers, 'tone' => 'from-emerald-500 to-lime-400'], ['label' => 'Inactive Members', 'value' => $inactiveMembers, 'tone' => 'from-amber-500 to-orange-400'], ['label' => 'Total Trainers', 'value' => $totalTrainers, 'tone' => 'from-violet-500 to-fuchsia-400'], ['label' => "Today's Attendance", 'value' => $todayAttendance, 'tone' => 'from-slate-700 to-slate-900'], ['label' => 'Pending Revenue', 'value' => '₹'.number_format($pendingRevenue,2), 'tone' => 'from-rose-500 to-orange-400']] as $card)
                <div class="rounded-[24px] border border-slate-200/70 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $card['label'] }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <p class="text-lg font-semibold text-slate-900">Revenue snapshot</p>
            <p class="mt-2 text-sm text-slate-500">Total revenue accumulated so far: ₹{{ number_format($totalRevenue,2) }}</p>
            <div class="mt-6 h-40 rounded-2xl bg-gradient-to-r from-blue-500 via-cyan-400 to-emerald-400" aria-hidden="true"></div>
        </div>
    </div>
</x-app-layout>