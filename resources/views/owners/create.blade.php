<x-app-layout>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">
        Add Owner
    </h1>

    <form
        action="{{ route('owners.store') }}"
        method="POST">

        @csrf

        <div class="mb-4">

            <label>Name</label>

            <input
                type="text"
                name="name"
                class="border p-2 w-full">

        </div>

        <div class="mb-4">

            <label>Email</label>

            <input
                type="email"
                name="email"
                class="border p-2 w-full">

        </div>

        <div class="mb-4">

            <label>Password</label>

            <input
                type="password"
                name="password"
                required
                minlength="6"
                class="border p-2 w-full">

        </div>

        <div class="mb-4">

            <label>Gym</label>

            @php
                $gymOptions = session('demo_mode') ? $gyms->where('email', 'demo@example.com') : $gyms;
            @endphp
            <select
                name="gym_id"
                class="border p-2 w-full">

                @foreach($gymOptions as $gym)

                    <option value="{{ $gym->id }}">
                        {{ $gym->name }}
                    </option>

                @endforeach

            </select>

        </div>

        <button
            class="bg-blue-600 text-white px-4 py-2 rounded">

            Save Owner

        </button>

    </form>

</div>

</x-app-layout>