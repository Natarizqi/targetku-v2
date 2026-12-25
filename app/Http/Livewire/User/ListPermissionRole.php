<?php

namespace App\Http\Livewire\User;

use Livewire\Component;

use App\Models\GrupPermission;

class ListPermissionRole extends Component
{
    protected $listeners = ['typeWeb'];

    public $typeweb;

    public function render()
    {
        // Cari Pasien
        $data['listPermission'] = GrupPermission::with('permissions')->get();

        return view('livewire.user.list-permission-role', $data);
    }

    public function typeWeb($typeweb)
    {
        $this->typeweb = $typeweb;
    }
}
