<?php

namespace App\Livewire\Setting;

use App\Models\PanduanSistem;

use Livewire\Attributes\On;
use Livewire\Component;

class PanduanSistemLampiranFile extends Component
{
    public $dataPanduanSistemId;

    public $loadingData = true;

    public function render()
    {
        $data['dataLampiran'] = $this->dataPanduanSistemId
            ? PanduanSistem::with('lampiranFile')->find($this->dataPanduanSistemId)
            : null;

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.panduan-sistem-lampiran-file', $data);
    }

    #[On('dataPanduanSistem')]
    public function dataPanduanSistem($dataPanduanSistemId = null, $panduanSistemId = null, $id = null): void
    {
        $this->dataPanduanSistemId = $dataPanduanSistemId ?? $panduanSistemId ?? $id;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData = true): void
    {
        $this->loadingData = (bool) $loadingData;
    }
}
