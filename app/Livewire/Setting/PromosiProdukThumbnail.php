<?php

namespace App\Livewire\Setting;

use Livewire\Attributes\On;
use Livewire\Component;

use App\Models\PromosiProduk;

class PromosiProdukThumbnail extends Component
{

    public $promosiProdukId;
    public $loadingData = false;

    public function render()
    {
        if ($this->promosiProdukId) {
            $data['data'] = PromosiProduk::where('id', $this->promosiProdukId)
                ->first();
        } else {
            $data['data'] = null;
        }

        $data['loadingData'] = $this->loadingData;

        return view('livewire.setting.promosi-produk-thumbnail', $data);
    }

    #[On('dataPromosiProduk')]
    public function dataPromosiProduk($promosiProdukId)
    {
        $this->promosiProdukId = $promosiProdukId;
        $this->loadingData = false;
    }

    #[On('loadingData')]
    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
