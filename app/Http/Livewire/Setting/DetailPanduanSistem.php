<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PanduanSistem;

class DetailPanduanSistem extends Component
{
    protected $listeners = ['dataPanduanSistem'];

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

    public function dataPanduanSistem($id)
    {
        $this->panduanSistemId = $id;
    }
}
