<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Gym;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'gym_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }

    public function hasRole(string $role): bool
    {
        return isset($this->role) && strtolower($this->role) === strtolower($role);
    }

    public function isPlatformAdmin(): bool
    {
        if (!isset($this->role)) {
            return false;
        }

        return in_array(strtolower($this->role), ['platform', 'super_admin'], true);
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isPlatformAdmin()) {
            return true;
        }

        $role = $this->role ?? '';
        $rolesConfig = config('permissions.roles', []);

        // normalize
        $roleKey = strtolower($role);

        $perms = $rolesConfig[$roleKey] ?? [];

        return in_array($permission, $perms, true);
    }
}