<?php

namespace App\Livewire\Setting;

use App\Models\PremiumBonus;

use Livewire\Attributes\On;
use Livewire\Component;

class PremiumBonusThumbnail extends Component
{
    public $premiumBonusId;

    public $loadingData = false;

    public function render()
    {
        $data['data'] = $this->premiumBonusId
            ? PremiumBonus::find($this->premiumBonusId)
            : null;

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.premium-bonus-thumbnail', $data);
    }

    #[On('dataPremiumBonus')]
    public function dataPremiumBonus($premiumBonusId = null, $id = null, $dataPremiumBonusId = null): void
    {
        $this->premiumBonusId = $premiumBonusId ?? $id ?? $dataPremiumBonusId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData = true): void
    {
        $this->loadingData = (bool) $loadingData;
    }
}
