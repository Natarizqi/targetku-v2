<?php

namespace App\Livewire\Instansi;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\EDokumen;

class LampiranEDokumen extends Component
{

    public $idLampiran;
    public $loadingData = true;

    public function render()
    {
        if ($this->idLampiran) {
            $data['data'] = EDokumen::where('id', $this->idLampiran)
                ->first();
        } else {
            $data['data'] = null;
        }

        $data['loadingData'] = $this->loadingData;

        return view('livewire.instansi.lampiran-e-dokumen', $data);
    }

    #[On('lampiranFile')]
    public function lampiranFile($idLampiran)
    {
        $this->idLampiran = $idLampiran;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
