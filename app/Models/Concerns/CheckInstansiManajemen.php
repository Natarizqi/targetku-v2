<?php

namespace App\Models\Concerns;

use App\Support\Tenancy\TenantContext;

trait CheckInstansiManajemen
{
    public function scopeCheckLoginInstansiManajemen($query)
    {
        return $this->applyTenantManajemenScope($query);
    }

    public function scopeCheckLoginManajemen($query)
    {
        return $this->applyTenantManajemenScope($query);
    }

    public function scopeCheckInstansiManual($query)
    {
        return $this->applyTenantManajemenScope($query);
    }

    private function applyTenantManajemenScope($query)
    {
        $tenant = TenantContext::current();

        if ($tenant->shouldScope()) {
            $instansiId = $tenant->instansiId();

            if ($instansiId === null) {
                return $query->whereRaw('1 = 0');
            }

            return $query->with('instansiManajemen')
                ->where($this->qualifyColumn('instansi_id'), $instansiId)
                ->whereHas('instansiManajemen');
        }

        return $query->with('instansiManajemen')->whereHas('instansiManajemen');
    }
}
