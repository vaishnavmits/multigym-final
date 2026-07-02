<h2>Create Gym</h2>

<form action="{{ route('gyms.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Gym Name"><br><br>

    <input type="email" name="email" placeholder="Email"><br><br>

    <input type="text" name="phone" placeholder="Phone"><br><br>

    <textarea name="address" placeholder="Address"></textarea><br><br>

    <button type="submit">
        Save Gym
    </button>
</form>