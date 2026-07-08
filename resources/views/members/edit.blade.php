<x-app-layout>
    <div class="space-y-6">
        <div class="rounded-[28px] border border-slate-200/70 bg-white/90 p-6 shadow-[0_20px_70px_rgba(15,23,42,0.08)] backdrop-blur">
            <nav class="text-sm text-slate-500">Dashboard / Members / Edit</nav>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Edit member</h1>
            <p class="mt-2 text-sm text-slate-500">Update the member details while keeping the same form behavior.</p>
        </div>

        <form action="{{ route('members.update',$member->id) }}" method="POST" class="rounded-[28px] border border-slate-200/70 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                    <p class="font-semibold">Please fix the following:</p>
                    <ul class="mt-1 list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-4">
                    @if(optional(auth()->user())->role === 'admin')
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Gym</label>
                                @php
                                    $gymOptions = session('demo_mode') ? $gyms->where('email', 'demo@example.com') : $gyms;
                                @endphp
                                <select name="gym_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                                    @foreach($gymOptions as $gym)
                                        <option value="{{ $gym->id }}" @selected($member->gym_id == $gym->id)>{{ $gym->name }}</option>
                                    @endforeach
                                </select>
                        </div>
                    @endif

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Membership Plan</label>
                        <select name="membership_id" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                            @foreach($memberships as $membership)
                                <option value="{{ $membership->id }}" {{ $member->membership_id == $membership->id ? 'selected' : '' }}>{{ $membership->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" name="name" value="{{ $member->name }}" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" name="email" value="{{ $member->email }}" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Phone</label>
                        <input type="text" name="phone" value="{{ $member->phone }}" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Address</label>
                        <textarea name="address" rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">{{ $member->address }}</textarea>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Date of Birth</label>
                            <input type="date" name="dob" value="{{ $member->dob }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Gender</label>
                            <select name="gender" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                                <option value="Male" {{ $member->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $member->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Join Date</label>
                            <input type="date" name="join_date" value="{{ $member->join_date }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Expiry Date</label>
                            <input type="date" name="expiry_date" value="{{ $member->expiry_date }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                        <select name="status" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm outline-none transition focus:border-blue-500">
                            <option value="1" {{ $member->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $member->status == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <button type="submit" class="rounded-2xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">Update Member</button>
                <a href="{{ route('members.index') }}" class="rounded-2xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>