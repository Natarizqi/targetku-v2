<?php

namespace App\Models\Scopes;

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

        $authUser = Auth::user();
        $action = Route::currentRouteName() ?? '';
        $explodeAction = explode('.', $action);
        $lastSegment = end($explodeAction);

        $isEditAction = in_array($lastSegment, ['edit', 'update', 'destroy'], true);
        $isListAction = $lastSegment === 'index' || str_contains($action, 'livewire.');

        if (! $isEditAction && ! $isListAction) {
            return;
        }

        $authUser->loadMissing('roles');
        $primaryRole = $authUser->roles->first();

        $restrict = ($isEditAction && $primaryRole?->ubah_data_user_lain === 'tidak')
            || ($isListAction && $primaryRole?->lihat_data_user_lain === 'tidak');

        if ($restrict) {
            $builder->where('user_id', $authUser->id);
        }
    }
}
