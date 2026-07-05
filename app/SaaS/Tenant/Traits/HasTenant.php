<?php

namespace App\SaaS\Tenant\Traits;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Schema;
use App\SaaS\Tenant\Scopes\TenantScope;

trait HasTenant
{
    protected static function tenantColumnName(): string
    {
        return 'gym_id';
    }

    protected static function shouldApplyTenantScope(): bool
    {
        $model = new static();

        return Schema::hasColumn($model->getTable(), static::tenantColumnName());
    }

    public static function bootHasTenant(): void
    {
        if (!static::shouldApplyTenantScope()) {
            return;
        }

        static::addGlobalScope(new TenantScope());

        static::creating(function (Model $model) {
            if (!Schema::hasColumn($model->getTable(), static::tenantColumnName())) {
                return;
            }

            if (!$model->gym_id && current_gym_id()) {
                $model->gym_id = current_gym_id();
            }
        });
    }

    public function initializeHasTenant(): void
    {
        if (!isset($this->fillable) || !in_array('gym_id', $this->fillable, true)) {
            $this->fillable[] = 'gym_id';
        }
    }

    public function gym(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Gym::class, 'gym_id');
    }

    public function scopeForTenant($query)
    {
        return $query->where($this->getTable() . '.gym_id', current_gym_id());
    }
}
