<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Members / Details</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Member details</h1>
            <p class="mt-2 text-sm text-slate-500">Review the selected member profile and membership context.</p>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Name</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->name }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Email</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->email }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Phone</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->phone }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Address</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->address }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Gym</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->gym->name ?? '' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Membership</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->membership->name ?? '' }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Join date</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->join_date }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-medium text-slate-500">Expiry date</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->expiry_date }}</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 md:col-span-2">
                    <p class="text-sm font-medium text-slate-500">Status</p>
                    <p class="mt-1 text-base font-semibold text-slate-900">{{ $member->status ? 'Active' : 'Inactive' }}</p>
                </div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('members.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Back</a>
            </div>
        </div>
    </div>
</x-app-layout>