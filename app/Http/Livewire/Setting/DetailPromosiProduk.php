<?php

namespace App\Http\Livewire\Setting;

use Livewire\Component;

use App\Models\PromosiProduk;

class DetailPromosiProduk extends Component
{
    protected $listeners = ['dataPromosiProduk'];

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

    public function dataPromosiProduk($id)
    {
        $this->promosiProdukId = $id;
    }
}
