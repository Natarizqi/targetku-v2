<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PanduanSistem;

class PanduanSistemLampiranFile extends Component
{
    protected $listeners = ['dataPanduanSistem', 'loadingData'];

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

    public function dataPanduanSistem($dataPanduanSistemId)
    {
        $this->dataPanduanSistemId = $dataPanduanSistemId;
        $this->loadingData = false;
    }

    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
