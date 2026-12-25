<?php

namespace App\Http\Livewire\DataManajemen;

use Livewire\Component;
use App\Models\DataManajemen;
use App\Helpers\Helpers;
use Illuminate\Support\Str;

class ImportResult extends Component
{
    protected $listeners = ['importPesertaResult'];

    public $user_baru;
    public function render()
    {
        if($this->user_baru == 0){
            return view('livewire.dataManajemen.importResult');
        }
        $dataManajemen = DataManajemen::whereIn('id', $this->user_baru['id'])->with('user')->get();
        return view('livewire.dataManajemen.importResult', compact('dataManajemen'));
    }

    public function importPesertaResult($id_user_baru)
    {
        $this->user_baru = $id_user_baru ?? 0;
    }
}
