<?php

namespace App\Livewire\User;

use App\Models\GrupPermission;

use Livewire\Attributes\On;
use Livewire\Component;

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
