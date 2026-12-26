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
        if ($this->dataPanduanSistemId) {
            $data['dataLampiran'] = PanduanSistem::where('id', $this->dataPanduanSistemId)
                ->with('lampiranFile')
                ->first();
        } else {
            $data['dataLampiran'] = null;
        }

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.panduan-sistem-lampiran-file', $data);
    }

    #[On('dataPanduanSistem')]
    public function dataPanduanSistem($dataPanduanSistemId)
    {
        $this->dataPanduanSistemId = $dataPanduanSistemId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
