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
        $data['panduanSistem'] = $this->panduanSistemId
            ? PanduanSistem::with('lampiranFile')->find($this->panduanSistemId)
            : null;

        $this->dispatch('tampilkanData');

        return view('livewire.setting.detail-panduan-sistem', $data);
    }

    #[On('detailPanduanSistem')]
    #[On('dataPanduanSistem')]
    public function dataPanduanSistem($id = null, $panduanSistemId = null, $dataPanduanSistemId = null): void
    {
        $this->panduanSistemId = $id ?? $panduanSistemId ?? $dataPanduanSistemId;
    }
}
