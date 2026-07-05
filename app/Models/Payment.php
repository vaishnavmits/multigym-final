<?php

namespace App\Models;

use App\SaaS\Tenant\Traits\HasTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = [
    'invoice_no',
    'gym_id',
    'member_id',
    'amount',
    'payment_date',
    'payment_method',
    'status'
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