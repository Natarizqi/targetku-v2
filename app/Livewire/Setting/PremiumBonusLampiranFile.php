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
        $data['dataLampiran'] = $this->dataPremiumBonusId
            ? PremiumBonus::with('lampiranFile')->find($this->dataPremiumBonusId)
            : null;

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.premium-bonus-lampiran-file', $data);
    }

    #[On('dataPremiumBonus')]
    public function dataPremiumBonus($dataPremiumBonusId = null, $premiumBonusId = null, $id = null): void
    {
        $this->dataPremiumBonusId = $dataPremiumBonusId ?? $premiumBonusId ?? $id;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData = true): void
    {
        $this->loadingData = (bool) $loadingData;
    }
}
