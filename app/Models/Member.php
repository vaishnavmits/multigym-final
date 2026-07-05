<?php

namespace App\Models;

use App\SaaS\Tenant\Traits\HasTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Member extends Model
{
    use HasFactory, HasTenant;

    protected $fillable = [
        'user_id',
        'gym_id',
        'membership_id',
        'name',
        'email',
        'phone',
        'address',
        'dob',
        'gender',
        'status',
        'join_date',
        'expiry_date',
    ];

    /*
    |----------------------------
    | RELATIONS
    |----------------------------
    */

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class, 'gym_id');
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class, 'membership_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'member_id');
    }

    public function workoutPlans(): HasMany
    {
        return $this->hasMany(WorkoutPlan::class, 'member_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'member_id');
    }

    /*
    |----------------------------
    | ACCESSORS (AUTO LOGIC)
    |----------------------------
    */

    // Check if member is expired
    public function getIsExpiredAttribute(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return Carbon::parse($this->expiry_date)->lt(now());
    }

    // Days left for expiry
    public function getDaysLeftAttribute(): int
    {
        if (!$this->expiry_date) {
            return 0;
        }

        return max(
            0,
            (int) now()->diffInDays(Carbon::parse($this->expiry_date), false)
        );
    }

    // Auto status label
    public function getStatusTextAttribute(): string
    {
        return $this->is_expired ? 'Expired' : 'Active';
    }
}