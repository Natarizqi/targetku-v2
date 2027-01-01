<?php

namespace App\Livewire\Setting;

use App\Models\PremiumBonus;

use Livewire\Attributes\On;
use Livewire\Component;

class DetailPremiumBonus extends Component
{
    public $premiumBonusId;

    public function render()
    {
        $data['premiumBonus'] = $this->premiumBonusId
            ? PremiumBonus::with('lampiranFile')->find($this->premiumBonusId)
            : null;

        $this->dispatch('tampilkanData');

        return view('livewire.setting.detail-premium-bonus', $data);
    }

    #[On('detailPremiumBonus')]
    #[On('dataPremiumBonus')]
    public function dataPremiumBonus($id = null, $premiumBonusId = null, $dataPremiumBonusId = null): void
    {
        $this->premiumBonusId = $id ?? $premiumBonusId ?? $dataPremiumBonusId;
    }
}
