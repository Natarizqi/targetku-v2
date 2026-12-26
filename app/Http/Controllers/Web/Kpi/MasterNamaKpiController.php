<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Kpi\MasterNamaKpiRequest;

use App\Helpers\Helpers;

use App\Models\MasterNamaKpi;
use App\Models\MasterAreaKinerjaUtama;

class MasterNamaKpiController extends Controller
{
    private $helpers;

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
    public function index($areaKinerjaUtama)
    {
        $data['areaKinerjaUtama'] = MasterAreaKinerjaUtama::where('id', $areaKinerjaUtama)->first();

        if ($data['areaKinerjaUtama'] == null) {
            return abort(404);
        }

        return view('contents.kpi.master.namaKpi.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MasterNamaKpiRequest $request, $areaKinerjaUtama)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::where('id', $areaKinerjaUtama)->first();

        if ($cekAreaKinerja == null) {
            return abort(404);
        }

        $saveData = DB::transaction(fn () => MasterNamaKpi::create([
            'area_kinerja_utama_id' => $areaKinerjaUtama,
            'nama' => $request->get('namaKpi'),
        ]));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data Nama KPI Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Data Nama KPI Gagal ditambahkan');

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($areaKinerjaUtama, $id)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::where('id', $areaKinerjaUtama)->first();

        if ($cekAreaKinerja == null) {
            return abort(404);
        }

        $namaKpi = MasterNamaKpi::where('id', $id)->first();

        if ($namaKpi == null) {
            return $this->helpers->retunJson(404, 'Data Nama KPI tidak ditemukan');
        }

        $dataNamaKpi = [
            'areaKinerjaUtamaId' => $namaKpi->area_kinerja_utama_id,
            'namaKpi' => $namaKpi->nama
        ];

        return $this->helpers->retunJson(200, 'Data Nama KPI ditemukan', $dataNamaKpi);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MasterNamaKpiRequest $request, $areaKinerjaUtama, $id)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::where('id', $areaKinerjaUtama)->first();

        if ($cekAreaKinerja == null) {
            return abort(404);
        }

        $namaKpi = MasterNamaKpi::find($id);
        if (! $namaKpi) {
            return $this->helpers->retunJson(404, 'Data Nama KPI tidak ditemukan');
        }

        $saveData = DB::transaction(fn () => $namaKpi->update([
            'area_kinerja_utama_id' => $areaKinerjaUtama,
            'nama' => $request->get('namaKpi'),
        ]));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data Nama KPI Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Data Nama KPI Gagal diupdate');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($areaKinerjaUtama, $id)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::where('id', $areaKinerjaUtama)->first();

        if ($cekAreaKinerja == null) {
            return abort(404);
        }

        $namaKpi = MasterNamaKpi::where('id', $id)
            ->withCount('dataKpi')
            ->first();

        if ($namaKpi) {
            if ($namaKpi->data_kpi_count != 0) {
                return $this->helpers->retunJson(400, 'Data Nama KPI gagal dihapus karena sudah digunakan untuk membuat KPI.');
            }

            DB::transaction(fn () => $namaKpi->delete());

            $response = $this->helpers->retunJson(200, 'Data Nama KPI Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Data Nama KPI Gagal dihapus');
        }

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listNamaKpi(Request $request, $areaKinerjaUtama)
    {
        $userLogin = Auth::user();

        $namaKpi = MasterNamaKpi::where('area_kinerja_utama_id', $areaKinerjaUtama)
            ->when($userLogin->user_type == 'App\Models\DataInstansi', function ($query) use ($userLogin) {
                return $query->whereHas('areaKinerjaUtama', function ($query) use ($userLogin) {
                    $query->where('instansi_id', $userLogin->user->instansi_id)
                        ->orWhere(function ($query) {
                            $query->where('instansi_id', NULL)
                                ->where('jenis_data', 'main');
                        })
                        ->withoutGlobalScope('cekInstansi');
                });
            })
            ->select('id', 'nama')
            ->get();

        $namaKpi ?
            $response = $this->helpers->retunJson(200, 'List Nama KPI ditemukan', $namaKpi) :
            $response = $this->helpers->retunJson(404, 'List Nama KPI tidak ditemukan');

        return $response;
    }
}
