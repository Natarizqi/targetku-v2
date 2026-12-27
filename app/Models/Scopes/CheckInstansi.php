<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

use App\Support\Tenancy\TenantContext;

class CheckInstansi implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $tenant = TenantContext::current();

        if (! $tenant->shouldScope()) {
            return;
        }

        $instansiId = $tenant->instansiId();

        // Fail-closed: user non-Admin tanpa tenant valid tidak boleh melihat data apa pun
        if ($instansiId === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $column = method_exists($model, 'tenantColumn')
            ? $model->tenantColumn()
            : 'instansi_id';

        $builder->where($model->qualifyColumn($column), $instansiId);
    }
}
