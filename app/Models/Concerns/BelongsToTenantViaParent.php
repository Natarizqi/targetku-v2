<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

use App\Support\Tenancy\TenantContext;

use App\Models\Scopes\CheckAksesPekerjaan;
use App\Models\Scopes\CheckAksesProker;

trait BelongsToTenantViaParent
{
    public static function bootBelongsToTenantViaParent(): void
    {
        static::addGlobalScope('tenantViaParent', function (Builder $builder): void {
            $tenant = TenantContext::current();

            if (! $tenant->shouldScope()) {
                return;
            }

            // Fail-closed: non-Admin tanpa tenant valid tidak boleh melihat data apa pun
            if ($tenant->instansiId() === null) {
                $builder->whereRaw('1 = 0');

                return;
            }

            /** @var self $model */
            $model = $builder->getModel();
            $relation = $model->tenantParentRelation();

            $builder->whereHas($relation, function (Builder $parentQuery): void {
                $parentQuery->withoutGlobalScope(CheckAksesProker::class)
                    ->withoutGlobalScope(CheckAksesPekerjaan::class);
            });
        });
    }

    abstract public function tenantParentRelation(): string;

    public function scopeWithoutTenant(Builder $query): Builder
    {
        return $query->withoutGlobalScope('tenantViaParent');
    }
}
