<h2>Gym List</h2>

<a href="{{ route('gyms.create') }}">
    Add New Gym
</a>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
    </tr>

    @foreach($gyms as $gym)
    <tr>
        <td>{{ $gym->name }}</td>
        <td>{{ $gym->email }}</td>
        <td>{{ $gym->phone }}</td>
    </tr>
    @endforeach

</table>