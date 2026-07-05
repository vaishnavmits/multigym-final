<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'gym_id',
        'feature_key',
        'value',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }
}
