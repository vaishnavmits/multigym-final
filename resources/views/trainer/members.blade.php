<!DOCTYPE html>
<html>
<head>
    <title>My Gym Members</title>
</head>
<body>

<h1>My Gym Members</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
    </tr>

    @foreach($members as $member)
        <tr>
            <td>{{ $member->id }}</td>
            <td>{{ $member->name }}</td>
            <td>{{ $member->email }}</td>
        </tr>
    @endforeach

</table>

</body>
</html>