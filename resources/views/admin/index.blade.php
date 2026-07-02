<x-app-layout>

<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">
        Super Admin Dashboard
    </h1>

    <table class="w-full border">

        <thead>

            <tr class="bg-gray-200">

                <th class="border p-2">
                    Gym
                </th>

                <th class="border p-2">
                    Members
                </th>

                <th class="border p-2">
                    Trainers
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($gyms as $gym)

            <tr>

                <td class="border p-2">
                    {{ $gym->name }}
                </td>

                <td class="border p-2">
                    {{ $gym->members_count }}
                </td>

                <td class="border p-2">
                    {{ $gym->trainers_count }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

</x-app-layout>