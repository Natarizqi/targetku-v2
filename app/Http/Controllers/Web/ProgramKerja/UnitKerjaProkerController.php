<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\UnitKerjaProkerRequest;

use App\Helpers\Helpers;

use App\Models\MasterUnitKerja;
use App\Models\ProgramKerjaData;

class UnitKerjaProkerController extends Controller
{
    public $helpers;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($programKerjaId)
    {
        $data['programKerja'] = ProgramKerjaData::where('id', $programKerjaId)->first();

        return view('contents.programKerja.unitKerja.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($programKerjaId, $id)
    {
        $returnKpi = [];

        return $this->helpers->retunJson(200, 'Unit Kerja ditemukan', $returnKpi);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($programKerjaId, $id)
    {
        try {
            DB::beginTransaction();

            $dataUnitKerja = MasterUnitKerja::where('id', $id)->first();
            $dataUnitKerja->programKerja()->detach($programKerjaId);

            DB::commit();

            return $this->helpers->retunJson(200, 'Unit Kerja berhasil dihapus');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Unit Kerja gagal dihapus');
        }
    }
}
