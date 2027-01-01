<?php

namespace App\Livewire\Setting;

use App\Models\PanduanSistem;

use Livewire\Attributes\On;
use Livewire\Component;

class PanduanSistemThumbnail extends Component
{
    public $panduanSistemId;

    public $loadingData = false;

    public function render()
    {
        $data['data'] = $this->panduanSistemId
            ? PanduanSistem::find($this->panduanSistemId)
            : null;

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.panduan-sistem-thumbnail', $data);
    }

    #[On('dataPanduanSistem')]
    public function dataPanduanSistem($panduanSistemId = null, $id = null, $dataPanduanSistemId = null): void
    {
        $this->panduanSistemId = $panduanSistemId ?? $id ?? $dataPanduanSistemId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData = true): void
    {
        $this->loadingData = (bool) $loadingData;
    }
}
