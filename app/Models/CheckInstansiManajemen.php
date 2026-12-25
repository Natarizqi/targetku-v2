<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;

trait CheckInstansiManajemen
{
    public function scopeCheckLoginInstansiManajemen($query)
    {
        if (Auth::user()->user_type == 'App\Models\DataInstansi') {
            $instansiManajemen = Auth::user()->user->id;
        } else {
            $instansiManajemen = null;
        }

        return $query->with('instansiManajemen')
            ->when($instansiManajemen, function ($query) use ($instansiManajemen) {
                $query->where('instansi_id', $instansiManajemen);
            })
            ->whereHas('instansiManajemen');
    }

    public function scopeCheckLoginManajemen($query)
    {
        if (Auth::user()->user_type == 'App\Models\DataManajemen') {
            $instansiManajemen = Auth::user()->user->instansi_id;
        } else {
            $instansiManajemen = null;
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
            if (Auth::user()->user_type != 'App\Models\Admin') {
                return $query->where('instansi_id', Auth::user()->user->instansi_id)->whereHas('instansiManajemen');
            }

            return $query->whereHas('instansiManajemen');
        }
    }
}
