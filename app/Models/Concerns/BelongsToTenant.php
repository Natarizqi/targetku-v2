<?php

namespace App\Models\Concerns;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

use App\Support\Tenancy\TenantContext;

use App\Models\Scopes\CheckInstansi;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new CheckInstansi);

        static::creating(function (Model $model): void {
            $tenant = TenantContext::current();

            if (! $tenant->shouldScope()) {
                return;
            }

            $instansiId = $tenant->instansiId();

            if ($instansiId === null) {
                throw new AuthorizationException('Akun Anda tidak terhubung ke instansi yang valid.');
            }

            $column = $model->tenantColumn();
            $model->setAttribute($column, $instansiId);
        });

        static::updating(function (Model $model): void {
            $tenant = TenantContext::current();

            if (! $tenant->shouldScope()) {
                return;
            }

            $instansiId = $tenant->instansiId();

            if ($instansiId === null) {
                throw new AuthorizationException('Akun Anda tidak terhubung ke instansi yang valid.');
            }

            $column = $model->tenantColumn();

            if ($model->isDirty($column)) {
                $model->setAttribute($column, $instansiId);
            }
        });
    }

    public function tenantColumn(): string
    {
        return 'instansi_id';
    }

    public function scopeWithoutTenant(Builder $query): Builder
    {
        return $query->withoutGlobalScope(CheckInstansi::class);
    }
}
