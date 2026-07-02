<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Payments</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Payments overview</h1>
                <p class="mt-2 text-sm text-slate-500">Keep invoices, receipts, and pending payments easy to scan.</p>
            </div>
            <a href="{{ route('payments.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                <svg class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                Add Payment
            </a>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">ID</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Member</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Amount</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Date</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Method</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Status</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($payments as $payment)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-4 py-3 text-sm text-slate-700">#{{ $payment->id }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ optional($payment->member)->name ?? 'N/A' }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">₹{{ $payment->amount }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $payment->payment_date }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $payment->payment_method }}</td>
                                <td class="px-4 py-3 text-sm">
                                    @if($payment->status == 1)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-600">Paid</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-600">Pending</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('payments.show', $payment->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-blue-200 hover:text-blue-600">View</a>
                                        <a href="{{ route('payments.edit', $payment->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-emerald-200 hover:text-emerald-600">Edit</a>
                                        <a href="{{ route('payments.pdf', $payment->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-violet-200 hover:text-violet-600">PDF</a>
                                        <a href="{{ route('payments.whatsapp', $payment->id) }}" target="_blank" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-cyan-200 hover:text-cyan-600">WhatsApp</a>
                                        <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Are you sure you want to delete this payment?')" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-rose-600 transition hover:bg-rose-100">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-sm text-slate-500">No payments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>