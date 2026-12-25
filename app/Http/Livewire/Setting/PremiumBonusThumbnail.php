<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PremiumBonus;

class PremiumBonusThumbnail extends Component
{
    protected $listeners = ['dataPremiumBonus', 'loadingData'];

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

    public function dataPremiumBonus($premiumBonusId)
    {
        $this->premiumBonusId = $premiumBonusId;
        $this->loadingData = false;
    }

    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
