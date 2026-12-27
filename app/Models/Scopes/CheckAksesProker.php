<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CheckAksesProker extends AbstractManajemenAccessScope
{
    public function apply(Builder $builder, Model $model): void
    {
        $manajemenId = $this->resolveRestrictedManajemenId();

        if ($manajemenId === null) {
            return;
        }

        $builder->where(function (Builder $query) use ($manajemenId): void {
            $query->where('program_kerja_data.leader_id', $manajemenId)
                ->orWhereHas('pekerjaan', function (Builder $subQuery) use ($manajemenId): void {
                    $subQuery->where('program_kerja_pekerjaan.leader_id', $manajemenId)
                        ->withoutGlobalScope(CheckAksesPekerjaan::class);
                });
        });
    }
}
