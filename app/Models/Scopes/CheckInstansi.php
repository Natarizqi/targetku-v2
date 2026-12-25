<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class CheckInstansi implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        $user = Auth::user();

        if ($user->user_type !== 'App\Models\Admin') {
            $user->loadMissing('user');
            $instansiId = $user->user?->instansi_id;

            if ($instansiId !== null) {
                $builder->where('instansi_id', $instansiId)->whereHas('instansi');
            }
        }
    }
}
