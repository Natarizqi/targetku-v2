<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class CheckAksesPekerjaan implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! auth()->check()) {
            return;
        }

        $authUser = Auth::user();

        if ($authUser->user_type !== 'App\Models\DataManajemen') {
            return;
        }

        $action = Route::currentRouteName() ?? '';
        $explodeAction = explode('.', $action);
        $lastSegment = end($explodeAction);

        $isEditAction = in_array($lastSegment, ['edit', 'update', 'destroy'], true);
        $isListAction = $lastSegment === 'index' || $lastSegment === 'datatable' || str_contains($action, 'livewire.');

        if (! $isEditAction && ! $isListAction) {
            return;
        }

        $authUser->loadMissing(['roles', 'user']);
        $userManajemen = $authUser->user?->id;

        if ($userManajemen === null) {
            return;
        }

        $primaryRole = $authUser->roles->first();

        $restrict = ($isEditAction && $primaryRole?->ubah_data_user_lain === 'tidak')
            || ($isListAction && $primaryRole?->lihat_data_user_lain === 'tidak');

        if ($restrict) {
            $builder->where(function (Builder $query) use ($userManajemen) {
                $query->where('program_kerja_pekerjaan.leader_id', $userManajemen)
                    ->orWhereHas('programKerja', function (Builder $subQuery) use ($userManajemen) {
                        $subQuery->where('program_kerja_data.leader_id', $userManajemen)
                            ->withoutGlobalScope(CheckAksesProker::class);
                    });
            });
        }
    }
}
