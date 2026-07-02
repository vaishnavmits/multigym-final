<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Payments / Edit</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit payment</h1>
            <p class="mt-2 text-sm text-slate-500">Update existing payment records with the same values and action flow.</p>
        </div>

        <form action="{{ route('payments.update', $payment->id) }}" method="POST" class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Member</label>
                    <select name="member_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ $payment->member_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Amount</label>
                    <input type="number" step="0.01" name="amount" value="{{ $payment->amount }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Payment Date</label>
                    <input type="date" name="payment_date" value="{{ $payment->payment_date }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Payment Method</label>
                    <select name="payment_method" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        <option value="Cash" {{ $payment->payment_method == 'Cash' ? 'selected' : '' }}>Cash</option>
                        <option value="UPI" {{ $payment->payment_method == 'UPI' ? 'selected' : '' }}>UPI</option>
                        <option value="Card" {{ $payment->payment_method == 'Card' ? 'selected' : '' }}>Card</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                    <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        <option value="1" {{ $payment->status == 1 ? 'selected' : '' }}>Paid</option>
                        <option value="0" {{ $payment->status == 0 ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Update Payment</button>
                <a href="{{ route('payments.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>