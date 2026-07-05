<?php

namespace App\Models;

use App\SaaS\Tenant\Traits\HasTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = [

        'user_id',
        'gym_id',
        'name',
        'email',
        'phone',
        'specialization',
        'status'

    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workoutPlans()
    {
        return $this->hasMany(WorkoutPlan::class, 'trainer_id');
    }
}