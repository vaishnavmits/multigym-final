<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Revenue</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Revenue analytics</h1>
                <p class="mt-2 text-sm text-slate-500">Monitor daily, monthly, yearly, and pending revenue in one dashboard.</p>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach([['label' => "Today's Revenue", 'value' => '₹'.number_format($todayRevenue,2), 'tone' => 'from-emerald-500 to-lime-400'], ['label' => 'Monthly Revenue', 'value' => '₹'.number_format($monthlyRevenue,2), 'tone' => 'from-blue-500 to-cyan-400'], ['label' => 'Yearly Revenue', 'value' => '₹'.number_format($yearlyRevenue,2), 'tone' => 'from-violet-500 to-fuchsia-400'], ['label' => 'Total Revenue', 'value' => '₹'.number_format($totalRevenue,2), 'tone' => 'from-slate-700 to-slate-900'], ['label' => 'Pending Revenue', 'value' => '₹'.number_format($pendingRevenue,2), 'tone' => 'from-rose-500 to-orange-400']] as $card)
                <div class="rounded-[24px] border border-slate-200/70 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">{{ $card['label'] }}</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $card['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <p class="text-lg font-semibold text-slate-900">Performance chart</p>
            <div class="mt-6 h-40 rounded-2xl bg-gradient-to-r from-cyan-400 via-blue-500 to-violet-500" aria-hidden="true"></div>
        </div>
    </div>
</x-app-layout>