<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkoutPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'trainer_id',
        'title',
        'description',
        'start_date',
        'end_date'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }
}