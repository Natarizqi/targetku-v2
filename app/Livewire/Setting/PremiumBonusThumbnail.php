<?php

namespace App\Livewire\Setting;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\PremiumBonus;

class PremiumBonusThumbnail extends Component
{

    public $premiumBonusId;
    public $loadingData = false;

    public function render()
    {
        if ($this->premiumBonusId) {
            $data['data'] = PremiumBonus::where('id', $this->premiumBonusId)
                ->first();
        } else {
            $data['data'] = null;
        }

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.premium-bonus-thumbnail', $data);
    }

    #[On('dataPremiumBonus')]
    public function dataPremiumBonus($premiumBonusId)
    {
        $this->premiumBonusId = $premiumBonusId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
