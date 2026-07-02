<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Attendance / Edit</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit attendance</h1>
            <p class="mt-2 text-sm text-slate-500">Adjust attendance details while keeping the same submission logic.</p>
        </div>

        <form action="{{ route('attendances.update',$attendance->id) }}" method="POST" class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Member</label>
                    <select name="member_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ $attendance->member_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Date</label>
                    <input type="date" name="date" value="{{ $attendance->date }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Check In</label>
                    <input type="time" name="check_in" value="{{ $attendance->check_in }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">Check Out</label>
                    <input type="time" name="check_out" value="{{ $attendance->check_out }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                </div>
            </div>
            <div class="mt-8 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Update Attendance</button>
                <a href="{{ route('attendances.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>