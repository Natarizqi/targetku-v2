<?php

namespace App\Livewire\Setting;

use App\Models\PanduanSistem;

use Livewire\Attributes\On;
use Livewire\Component;

class DetailPanduanSistem extends Component
{
    public $panduanSistemId;

    public function render()
    {
        if ($this->panduanSistemId) {
            $data['panduanSistem'] = PanduanSistem::where('id', $this->panduanSistemId)
                ->with('lampiranFile')
                ->first();
        } else {
            $data['panduanSistem'] = null;
        }

        $this->dispatch('tampilkanData');

        return view('livewire.setting.detail-panduan-sistem', $data);
    }

    #[On('dataPanduanSistem')]
    public function dataPanduanSistem($id)
    {
        $this->panduanSistemId = $id;
    }
}
