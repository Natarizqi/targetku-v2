<?php

namespace App\Livewire\Setting;

use App\Models\PremiumBonus;

use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class PremiumBonusListShow extends Component
{
    use WithPagination;

    public $search = '';

    public $filter = 'semua';

    public $mode = 'list';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        $this->filter = in_array($filter, ['semua', 'unggulan'], true) ? $filter : 'semua';
        $this->resetPage();
    }

    public function render()
    {
        $search = trim((string) $this->search);
        $mode = $this->mode;
        $paginate = $mode === 'list' ? 9 : 3;

        $baseQuery = PremiumBonus::with('lampiranFile')
            ->withCount('lampiranFile')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('deskripsi', 'like', '%' . $search . '%');
                });
            })
            ->when($mode === 'homepage' || $this->filter === 'unggulan', fn ($q) => $q->where('unggulan', 'ya'))
            ->orderByRaw("CASE WHEN unggulan = 'ya' THEN 0 ELSE 1 END")
            ->orderBy('id', 'asc');

        $premiumBonus = $baseQuery->paginate($paginate);

        $featured = ($mode === 'list' && $search === '' && $this->filter === 'semua' && $premiumBonus->currentPage() === 1)
            ? $premiumBonus->first(fn ($b) => $b->unggulan === 'ya') ?? $premiumBonus->first()
            : null;

        $totalSemua = PremiumBonus::count();
        $totalUnggulan = PremiumBonus::where('unggulan', 'ya')->count();

        $this->dispatch('tampilkanDataPremiumBonus');

        return view('livewire.setting.premium-bonus-list-show', [
            'premiumBonus' => $premiumBonus,
            'featured' => $featured,
            'totalSemua' => $totalSemua,
            'totalUnggulan' => $totalUnggulan,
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
