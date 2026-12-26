<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\MasterUnitKerjaRequest;

use App\Models\DataInstansi;
use App\Models\MasterUnitKerja;

class MasterUnitKerjaController extends Controller
{
    public Helpers $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        return view('contents.instansi.master.unitKerja.index', [
            'instansi' => DataInstansi::withoutGlobalScope('statusAktif')->orderBy('nama_instansi')->get(),
        ]);
    }

    public function store(MasterUnitKerjaRequest $request)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $saveData = DB::transaction(fn () => MasterUnitKerja::create([
            'instansi_id' => $instansiId,
            'status' => $request->get('statusData'),
            'nama' => $request->get('namaUnitKerja'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Unit Kerja berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Unit Kerja gagal ditambahkan');
    }

    public function show($id)
    {
        $unitKerja = MasterUnitKerja::withoutGlobalScope('cekStatus')->find($id);

        if (! $unitKerja) {
            return $this->helpers->retunJson(404, 'Unit Kerja tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Unit Kerja ditemukan', [
            'namaUnitKerja' => $unitKerja->nama,
            'statusData' => $unitKerja->status,
            'instansiId' => $unitKerja->instansi_id,
        ]);
    }

    public function edit($id)
    {
        return $this->show($id);
    }

    public function update(MasterUnitKerjaRequest $request, $id)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $unitKerja = MasterUnitKerja::withoutGlobalScope('cekStatus')->find($id);

        if (! $unitKerja) {
            return $this->helpers->retunJson(404, 'Unit Kerja tidak ditemukan');
        }

        DB::transaction(fn () => $unitKerja->update([
            'instansi_id' => $instansiId,
            'status' => $request->get('statusData'),
            'nama' => $request->get('namaUnitKerja'),
        ]));

        return $this->helpers->retunJson(200, 'Unit Kerja berhasil diperbarui');
    }

    public function destroy($id)
    {
        $unitKerja = MasterUnitKerja::withoutGlobalScope('cekStatus')->find($id);

        if (! $unitKerja) {
            return $this->helpers->retunJson(400, 'Unit Kerja tidak ditemukan');
        }

        DB::transaction(fn () => $unitKerja->delete());

        return $this->helpers->retunJson(200, 'Unit Kerja berhasil dihapus');
    }

    public function listUnitKerja(Request $request)
    {
        $instansiId = $request->get('instansiId');
        $search = (string) $request->get('search', '');

        $listUnitKerja = MasterUnitKerja::select('id', 'nama', 'instansi_id')
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId))
            ->when($search !== '', fn ($q) => $q->where('nama', 'LIKE', '%' . $search . '%'))
            ->orderBy('nama')
            ->paginate(200, ['*'], 'page', (int) $request->get('page', 1));

        return $this->helpers->retunJson(200, 'List Unit Kerja ditemukan', $listUnitKerja);
    }
}
