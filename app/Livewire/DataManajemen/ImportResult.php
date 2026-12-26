<?php

namespace App\Livewire\DataManajemen;

use App\Models\DataManajemen;

use Livewire\Attributes\On;
use Livewire\Component;

class ImportResult extends Component
{
    public $user_baru;

    public function render()
    {
        if ($this->user_baru == 0) {
            return view('livewire.dataManajemen.importResult');
        }
        $dataManajemen = DataManajemen::whereIn('id', $this->user_baru['id'])->with('user')->get();

        return view('livewire.dataManajemen.importResult', compact('dataManajemen'));
    }

    #[On('importPesertaResult')]
    public function importPesertaResult($id_user_baru)
    {
        $this->user_baru = $id_user_baru ?? 0;
    }
}
