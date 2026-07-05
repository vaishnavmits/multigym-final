<?php

namespace App\Models;

use App\SaaS\Tenant\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkoutPlan extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = [
    'gym_id',
    'member_id',
    'trainer_id',
    'title',
    'description',
    'start_date',
    'end_date',
];

    public function gym()
    {
        return $this->belongsTo(Gym::class, 'gym_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }
}