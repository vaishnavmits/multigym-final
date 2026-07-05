<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeatureUsage extends Model
{
    use HasFactory;

    protected $table = 'feature_usage';

    protected $fillable = [
        'gym_id',
        'feature_key',
        'usage_count',
        'payload',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class);
    }
}
