<x-app-layout>
    <div class="flex min-h-[60vh] items-center justify-center px-4">
        <div class="w-full max-w-xl rounded-[28px] border border-rose-200 bg-white p-8 text-center shadow-[0_20px_70px_rgba(15,23,42,0.08)]">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-100 text-2xl">⚠️</div>
            <h1 class="mt-6 text-3xl font-semibold text-slate-900">Your membership has expired</h1>
            <p class="mt-3 text-sm text-slate-500">Please renew to continue using the gym system without interruption.</p>
            <a href="{{ route('payments.create') }}" class="mt-8 inline-flex rounded-2xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">Renew now</a>
        </div>
    </div>
</x-app-layout>