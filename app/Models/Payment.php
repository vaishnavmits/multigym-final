<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

  protected $fillable = [
    'invoice_no',
    'gym_id',
    'member_id',
    'amount',
    'payment_date',
    'payment_method',
    'status'
];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}