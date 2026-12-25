<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PremiumBonus;

class DetailPremiumBonus extends Component
{
    protected $listeners = ['dataPremiumBonus'];

    public $premiumBonusId;

    public function render()
    {
        if ($this->premiumBonusId) {
            $data['premiumBonus'] = PremiumBonus::where('id', $this->premiumBonusId)
                ->with('lampiranFile')
                ->first();
        } else {
            $data['premiumBonus'] = null;
        }

        $this->dispatch('tampilkanData');

        return view('livewire.setting.detail-premium-bonus', $data);
    }

    public function dataPremiumBonus($id)
    {
        $this->premiumBonusId = $id;
    }
}
