<?php

namespace App\Livewire\Setting;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\PanduanSistem;

class PanduanSistemThumbnail extends Component
{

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

    #[On('dataPanduanSistem')]
    public function dataPanduanSistem($panduanSistemId)
    {
        $this->panduanSistemId = $panduanSistemId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
