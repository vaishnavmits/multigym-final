<?php

namespace App\SaaS\Tenant\Services;

use App\Models\Gym;
use Illuminate\Contracts\Auth\Factory as AuthFactory;

class GymResolver
{
    protected ?Gym $gym = null;
    protected string $tenantModel;
    protected AuthFactory $auth;

    public function __construct(string $tenantModel)
    {
        $this->tenantModel = $tenantModel;
        $this->auth = auth();
    }

    /**
     * Resolve and return the current tenant gym.
     */
    public function current(): ?Gym
    {
        if ($this->gym !== null) {
            return $this->gym;
        }

        return $this->gym = $this->resolve();
    }

    /**
     * Return the current gym id or null when no tenant exists.
     */
    public function id(): ?int
    {
        return $this->current()?->id;
    }

    /**
     * Determine whether a current tenant has been resolved.
     */
    public function exists(): bool
    {
        return $this->current() !== null;
    }

    /**
     * Clear any resolved tenant during the current request.
     */
    public function clear(): void
    {
        $this->gym = null;
    }

    /**
     * Resolve the current tenant gym from the authenticated user.
     */
    public function resolve(): ?Gym
    {
        $user = $this->auth->guard()->user();

        if (!$user) {
            return null;
        }

        if ($user->gym_id === null) {
            return null;
        }

        return (new $this->tenantModel)::find($user->gym_id);
    }
}
