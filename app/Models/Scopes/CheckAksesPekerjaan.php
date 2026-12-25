<?php

namespace App\Models\Scopes;

use App\Models\User;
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
        $action = Route::currentRouteName() ?? '';
        $explodeAction = explode('.', $action);
        $lastSegment = end($explodeAction);

        $user = User::where('id', $authUser->id)->with('roles')->first();
        $primaryRole = $user?->roles->first();

        if ($authUser->user_type === 'App\Models\DataManajemen') {
            $authUser->loadMissing('user');
            $userManajemen = $authUser->user?->id;

            if ($userManajemen === null) {
                return;
            }

            if (in_array($lastSegment, ['edit', 'update', 'destroy'], true)) {
                if ($primaryRole?->ubah_data_user_lain === 'tidak') {
                    $builder->where(function (Builder $query) use ($userManajemen) {
                        $query->where('program_kerja_pekerjaan.leader_id', $userManajemen)
                            ->orWhereHas('programKerja', function (Builder $subQuery) use ($userManajemen) {
                                $subQuery->where('program_kerja_data.leader_id', $userManajemen)
                                    ->withoutGlobalScope(CheckAksesProker::class);
                            });
                    });
                }
            }

            if ($lastSegment === 'index' || $lastSegment === 'datatable' || str_contains($action, 'livewire.')) {
                if ($primaryRole?->lihat_data_user_lain === 'tidak') {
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
    }
}
