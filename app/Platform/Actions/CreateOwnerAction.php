<?php

namespace App\Platform\Actions;

use App\Models\Gym;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateOwnerAction
{
    public function handle(Gym $gym, array $data): User
    {
        return User::create([
            'name' => $data['owner_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'owner',
            'gym_id' => $gym->id,
        ]);
    }
}
