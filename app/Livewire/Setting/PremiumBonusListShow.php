<?php

namespace App\Livewire\Setting;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

use App\Models\PremiumBonus;

class PremiumBonusListShow extends Component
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
            $paginate = 3;
        }

        $data['premiumBonus'] = PremiumBonus::query()
            ->when($search, function ($query) use ($search) {
                return $query->where(function ($query) use ($search) {
                    return $query->where('judul', 'like', '%' . $search . '%');
                });
            })
            ->when($mode == 'homepage', function ($query) {
                return $query->where('unggulan', 'ya');
            })
            ->orderBy('created_at', 'asc')
            ->paginate($paginate);

        $data['mode'] = $this->mode;
        $this->dispatch('tampilkanDataPremiumBonus');

        return view('livewire.setting.premium-bonus-list-show', $data);
    }

    #[On('cariData')]
    public function cariData($dataFilter)
    {
        $this->search = $dataFilter['search'];
    }
}
