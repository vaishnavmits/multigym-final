<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'gym_id',
        'name',
        'duration',
        'price',
        'description',
        'status'
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }
    public function members()
{
    return $this->hasMany(Member::class);
}
}
