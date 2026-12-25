<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PanduanSistem;

class PanduanSistemThumbnail extends Component
{
    protected $listeners = ['dataPanduanSistem', 'loadingData'];

    public $panduanSistemId;
    public $loadingData = false;

    public function render()
    {
        if ($this->panduanSistemId) {
            $data['data'] = PanduanSistem::where('id', $this->panduanSistemId)
                ->first();
        } else {
            $data['data'] = null;
        }

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.panduan-sistem-thumbnail', $data);
    }

    public function dataPanduanSistem($panduanSistemId)
    {
        $this->panduanSistemId = $panduanSistemId;
        $this->loadingData = false;
    }

    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
