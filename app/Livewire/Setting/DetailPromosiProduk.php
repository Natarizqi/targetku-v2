<?php

namespace App\Livewire\Setting;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\PromosiProduk;

class DetailPromosiProduk extends Component
{

    public $promosiProdukId;

    public function render()
    {
        if ($this->promosiProdukId) {
            $data['promosiProduk'] = PromosiProduk::where('id', $this->promosiProdukId)
                ->first();
        } else {
            $data['promosiProduk'] = null;
        }

        $this->dispatch('tampilkanData');

        return view('livewire.setting.detail-promosi-produk', $data);
    }

    #[On('dataPromosiProduk')]
    public function dataPromosiProduk($id)
    {
        $this->promosiProdukId = $id;
    }
}
