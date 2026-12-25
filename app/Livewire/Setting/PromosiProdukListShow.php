<?php

namespace App\Livewire\Setting;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

use App\Models\PromosiProduk;

class PromosiProdukListShow extends Component
{
    use WithPagination;


    public $search = null;
    public $mode = 'list';

    public function render()
    {
        $search = $this->search;
        $mode = $this->mode;

        if ($mode == 'list') {
            $paginate = 10;
        } else {
            $paginate = 2;
        }

        $data['promosiProduk'] = PromosiProduk::query()
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($query) use ($search) {
                    return $query->where('judul', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('created_at', 'asc')
            ->paginate($paginate);

        $data['mode'] = $this->mode;
        $this->dispatch('tampilkanDataPromosiProduk');

        return view('livewire.setting.promosi-produk-list-show', $data);
    }

    #[On('cariData')]
    public function cariData($dataFilter)
    {
        $this->search = $dataFilter['search'];
    }
}
