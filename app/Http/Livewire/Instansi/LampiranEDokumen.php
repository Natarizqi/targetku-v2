<?php

namespace App\Http\Livewire\Instansi;

use Livewire\Component;

use App\Models\EDokumen;

class LampiranEDokumen extends Component
{
    protected $listeners = ['lampiranFile', 'loadingData'];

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

    public function lampiranFile($idLampiran)
    {
        $this->idLampiran = $idLampiran;
        $this->loadingData = false;
    }

    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
