<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GymSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'gym_id',
        'logo',
        'theme',
        'currency',
        'timezone',
        'business_hours',
        'invoice_settings',
        'tax_rate',
        'language',
    ];

    protected $casts = [
        'invoice_settings' => 'array',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }
}
