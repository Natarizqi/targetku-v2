<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Auth;

trait CheckInstansiManajemen
{
    public function scopeCheckLoginInstansiManajemen($query)
    {
        $authUser = Auth::user();
        $instansiManajemen = null;

        if ($authUser && $authUser->user_type === 'App\Models\DataInstansi') {
            $authUser->loadMissing('user');
            $instansiManajemen = $authUser->user?->id;
        }

        return $query->with('instansiManajemen')
            ->when($instansiManajemen, function ($query) use ($instansiManajemen) {
                $query->where('instansi_id', $instansiManajemen);
            })
            ->whereHas('instansiManajemen');
    }

    public function scopeCheckLoginManajemen($query)
    {
        $authUser = Auth::user();
        $instansiManajemen = null;

        if ($authUser && $authUser->user_type === 'App\Models\DataManajemen') {
            $authUser->loadMissing('user');
            $instansiManajemen = $authUser->user?->instansi_id;
        }

        return $query->with('instansiManajemen')
            ->when($instansiManajemen, function ($query) use ($instansiManajemen) {
                $query->where('instansi_id', $instansiManajemen);
            })
            ->whereHas('instansiManajemen');
    }

    public function scopeCheckInstansiManual($query)
    {
        if (auth()->check()) {
            $authUser = Auth::user();

            if ($authUser->user_type !== 'App\Models\Admin') {
                $authUser->loadMissing('user');

                return $query->where('instansi_id', $authUser->user?->instansi_id)
                    ->whereHas('instansiManajemen');
            }

            return $query->whereHas('instansiManajemen');
        }

        return $query;
    }
}
