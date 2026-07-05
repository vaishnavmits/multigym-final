<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'gym_id',
        'name',
        'address',
        'phone',
        'email',
        'status',
        'manager_id',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
