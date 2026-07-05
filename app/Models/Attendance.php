<?php

namespace App\Models;

use App\SaaS\Tenant\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Member;

class Attendance extends Model
{
    use HasFactory, HasTenant;

   protected $fillable = [
    'gym_id',
    'member_id',
    'trainer_id',
    'date',
    'check_in',
    'check_out',
];

    public function gym()
    {
        return $this->belongsTo(Gym::class, 'gym_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}