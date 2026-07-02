<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur xl:flex-row xl:items-center xl:justify-between">
            <div>
                <nav class="text-sm text-slate-500">Dashboard / Attendance</nav>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Attendance log</h1>
                <p class="mt-2 text-sm text-slate-500">Review check-ins and support daily fitness tracking.</p>
            </div>
            <a href="{{ route('attendances.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                <svg class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
                Mark Attendance
            </a>
        </div>

        <div class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">ID</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Member</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Date</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Check In</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Check Out</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-slate-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($attendances as $attendance)
                            <tr class="transition hover:bg-slate-50">
                                <td class="px-4 py-3 text-sm text-slate-700">#{{ $attendance->id }}</td>
                                <td class="px-4 py-3 text-sm font-semibold text-slate-900">{{ $attendance->member->name }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $attendance->date }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $attendance->check_in }}</td>
                                <td class="px-4 py-3 text-sm text-slate-700">{{ $attendance->check_out }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('attendances.edit',$attendance->id) }}" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-slate-600 transition hover:border-emerald-200 hover:text-emerald-600">Edit</a>
                                        <form action="{{ route('attendances.destroy',$attendance->id) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-rose-600 transition hover:bg-rose-100">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>