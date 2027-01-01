<?php

namespace App\Livewire\Setting;

use App\Models\PromosiProduk;

use Livewire\Attributes\On;
use Livewire\Component;

class PromosiProdukThumbnail extends Component
{
    public $promosiProdukId;

    public $loadingData = false;

    public function render()
    {
        $data['data'] = $this->promosiProdukId
            ? PromosiProduk::find($this->promosiProdukId)
            : null;

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.promosi-produk-thumbnail', $data);
    }

    #[On('dataPromosiProduk')]
    public function dataPromosiProduk($promosiProdukId = null, $id = null): void
    {
        $this->promosiProdukId = $promosiProdukId ?? $id;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData = true): void
    {
        $this->loadingData = (bool) $loadingData;
    }
}
