<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\ProgramKerja\UnitKerjaProkerRequest;

use App\Models\MasterUnitKerja;
use App\Models\ProgramKerjaData;

class UnitKerjaProkerController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index($programKerjaId)
    {
        $data['programKerja'] = ProgramKerjaData::find($programKerjaId);

        return view('contents.programKerja.unitKerja.index', $data);
    }

    public function store(UnitKerjaProkerRequest $request, $programKerjaId)
    {
        try {
            DB::beginTransaction();

            $dataUnitKerja = MasterUnitKerja::where('id', $request->get('listUnitKerja'))->first();

            $dataUnitKerja->programKerja()->syncWithoutDetaching($programKerjaId);

            DB::commit();

            return $this->helpers->retunJson(200, 'Unit Kerja berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Unit Kerja gagal ditambahkan');
        }
    }

    public function edit($programKerjaId, $id)
    {
        $returnKpi = [];

        return $this->helpers->retunJson(200, 'Unit Kerja ditemukan', $returnKpi);
    }

    public function update(UnitKerjaProkerRequest $request, $programKerjaId, $id)
    {
        try {
            DB::beginTransaction();

            $dataUnitKerja = MasterUnitKerja::where('id', $request->get('listUnitKerja'))->first();
            $dataUnitKerja->programKerja()->syncWithoutDetaching($programKerjaId);

            DB::commit();

            return $this->helpers->retunJson(200, 'Unit Kerja berhasil diperbarui');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Unit Kerja gagal diperbarui');
        }
    }

    public function destroy($programKerjaId, $id)
    {
        try {
            DB::beginTransaction();

            $dataUnitKerja = MasterUnitKerja::find($id);
            $dataUnitKerja->programKerja()->detach($programKerjaId);

            DB::commit();

            return $this->helpers->retunJson(200, 'Unit Kerja berhasil dihapus');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Unit Kerja gagal dihapus');
        }
    }
}
