<?php

namespace App\Models\Scopes;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class CheckUser implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        $userId = Auth::user()->id;
        $action = Route::currentRouteName() ?? '';
        $explodeAction = explode('.', $action);
        $lastSegment = end($explodeAction);

        $user = User::where('id', $userId)->with('roles')->first();
        $primaryRole = $user?->roles->first();

        if (in_array($lastSegment, ['edit', 'update', 'destroy'], true)) {
            if ($primaryRole?->ubah_data_user_lain === 'tidak') {
                $builder->where('user_id', $userId);
            }
        }

        if ($lastSegment === 'index' || str_contains($action, 'livewire.')) {
            if ($primaryRole?->lihat_data_user_lain === 'tidak') {
                $builder->where('user_id', $userId);
            }
        }
    }
}
