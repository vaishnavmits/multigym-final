<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Member; // ✅ IMPORTANT ADD THIS

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'date',
        'check_in',
        'check_out'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}