<?php

namespace App\Livewire\Setting;

use App\Models\PromosiProduk;

use Livewire\Attributes\On;
use Livewire\Component;

class DetailPromosiProduk extends Component
{
    public $promosiProdukId;

    public function render()
    {
        $data['promosiProduk'] = $this->promosiProdukId
            ? PromosiProduk::find($this->promosiProdukId)
            : null;

        $this->dispatch('tampilkanData');

        return view('livewire.setting.detail-promosi-produk', $data);
    }

    #[On('detailPromosiProduk')]
    #[On('dataPromosiProduk')]
    public function dataPromosiProduk($id = null, $promosiProdukId = null): void
    {
        $this->promosiProdukId = $id ?? $promosiProdukId;
    }
}
