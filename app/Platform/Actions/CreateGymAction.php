<?php

namespace App\Platform\Actions;

use App\Models\Gym;
use Illuminate\Support\Str;
use RuntimeException;

class CreateGymAction
{
    public function handle(array $data): Gym
    {
        $gym = Gym::create([
            'uuid' => Str::uuid()->toString(),
            'name' => $data['gym_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'status' => true,
        ]);

        if (! $gym->exists || ! $gym->getKey()) {
            throw new RuntimeException('Gym creation failed.');
        }

        return $gym;
    }
}
