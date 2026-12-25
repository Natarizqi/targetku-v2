<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PromosiProduk;

class PromosiProdukThumbnail extends Component
{
    protected $listeners = ['dataPromosiProduk', 'loadingData'];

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

    public function dataPromosiProduk($promosiProdukId)
    {
        $this->promosiProdukId = $promosiProdukId;
        $this->loadingData = false;
    }

    public function loadingData($loadingData)
    {
        $this->loadingData = true;
    }
}
