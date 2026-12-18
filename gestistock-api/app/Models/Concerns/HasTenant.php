<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait HasTenant
{
    public static function bootHasTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (Auth::check()) {
                $builder->where(
                    $builder->getModel()->getTable() . '.tenant_id',
                    Auth::user()->tenant_id
                );
            }
        });

        static::creating(function ($model) {
            if (!$model->tenant_id && Auth::check()) {
                $model->tenant_id = Auth::user()->tenant_id;
            }
        });
    }

    public function scopeForTenant(Builder $builder, int $tenantId): Builder
    {
        return $builder->where($this->getTable() . '.tenant_id', $tenantId);
    }

    public function tenant()
    {
        return $this->belongsTo(\App\Models\User::class, 'tenant_id');
    }
}
