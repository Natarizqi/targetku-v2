<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PremiumBonus;

class PremiumBonusLampiranFile extends Component
{
    protected $listeners = ['dataPremiumBonus', 'loadingData'];

    public $dataPremiumBonusId;
    public $loadingData = true;

    public function render()
    {
        if ($this->dataPremiumBonusId) {
            $data['dataLampiran'] = PremiumBonus::where('id', $this->dataPremiumBonusId)
                ->with('lampiranFile')
                ->first();
        } else {
            $data['dataLampiran'] = null;
        }

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.premium-bonus-lampiran-file', $data);
    }

    public function dataPremiumBonus($dataPremiumBonusId)
    {
        $this->dataPremiumBonusId = $dataPremiumBonusId;
        $this->loadingData = false;
    }

    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
