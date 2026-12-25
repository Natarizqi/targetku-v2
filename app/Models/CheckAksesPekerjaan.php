<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class CheckAksesPekerjaan implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        if (auth()->check()) {
            $userId = Auth::user()->id;
            $action = Route::currentRouteName();
            $explodeAction = explode('.', $action);

            $user = User::where('id', $userId)->with('roles')->first();

            if (Auth::user()->user_type == 'App\Models\DataManajemen') {
                $userManajemen = Auth::user()->user->id;

                if (end($explodeAction) == 'edit' || end($explodeAction) == 'update' || end($explodeAction) == 'destroy') {
                    if ($user->roles[0]->ubah_data_user_lain == 'tidak') {
                        $builder->where('program_kerja_pekerjaan.leader_id', $userManajemen)
                            ->orWhereHas('programKerja', function ($query) use ($userManajemen) {
                                $query->where('program_kerja_data.leader_id', $userManajemen)
                                    ->withoutGlobalScope(CheckAksesProker::class);
                            });
                    }
                }

                if (end($explodeAction) == 'index' || $action == 'livewire.message' || end($explodeAction) == 'datatable') {
                    if ($user->roles[0]->lihat_data_user_lain == 'tidak') {
                        $builder->where('program_kerja_pekerjaan.leader_id', $userManajemen)
                            ->orWhereHas('programKerja', function ($query) use ($userManajemen) {
                                $query->where('program_kerja_data.leader_id', $userManajemen)
                                    ->withoutGlobalScope(CheckAksesProker::class);
                            });
                    }
                }
            }
        }
    }
}
