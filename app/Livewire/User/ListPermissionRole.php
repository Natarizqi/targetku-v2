<?php

namespace App\Livewire\User;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\GrupPermission;

class ListPermissionRole extends Component
{

    public $typeweb;

    public function render()
    {
        // Cari Pasien
        $data['listPermission'] = GrupPermission::with('permissions')->get();

        return view('livewire.user.list-permission-role', $data);
    }

    #[On('typeWeb')]
    public function typeWeb($typeweb)
    {
        $this->typeweb = $typeweb;
    }
}
