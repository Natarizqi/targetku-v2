<?php

namespace App\Livewire\Setting;

use App\Models\PremiumBonus;

use Livewire\Attributes\On;
use Livewire\Component;

class PremiumBonusLampiranFile extends Component
{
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

    #[On('dataPremiumBonus')]
    public function dataPremiumBonus($dataPremiumBonusId)
    {
        $this->dataPremiumBonusId = $dataPremiumBonusId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
