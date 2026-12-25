<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
 
class CheckUser implements Scope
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
            if (end($explodeAction) == 'edit' || end($explodeAction) == 'update' || end($explodeAction) == 'destroy') {
                if ($user->roles[0]->ubah_data_user_lain == 'tidak') {
                    $builder->where('user_id', $userId);
                }
            }
            if (end($explodeAction) == 'index' || $action == 'livewire.message') {
                if ($user->roles[0]->lihat_data_user_lain == 'tidak') {
                    $builder->where('user_id', $userId);
                }
            }
        }
    }
}