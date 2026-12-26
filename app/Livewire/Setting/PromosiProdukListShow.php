<?php

namespace App\Livewire\Setting;

use App\Models\PromosiProduk;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PromosiProdukListShow extends Component
{
    use WithPagination;

    public $search = '';

    public $mode = 'list';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $search = trim((string) $this->search);
        $mode = $this->mode;
        $paginate = $mode === 'list' ? 9 : 2;

        $promosiProduk = PromosiProduk::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('id', 'asc')
            ->paginate($paginate);

        $featured = ($mode === 'list' && $search === '' && $promosiProduk->currentPage() === 1)
            ? $promosiProduk->first()
            : null;

        $this->dispatch('tampilkanDataPromosiProduk');

        return view('livewire.setting.promosi-produk-list-show', [
            'promosiProduk' => $promosiProduk,
            'featured' => $featured,
            'mode' => $mode,
        ]);
    }

    #[On('cariData')]
    public function cariData($dataFilter): void
    {
        $this->search = $dataFilter['search'] ?? '';
        $this->resetPage();
    }
}
