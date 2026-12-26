<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\Kpi\MasterNamaKpiRequest;

use App\Models\MasterAreaKinerjaUtama;
use App\Models\MasterNamaKpi;

class MasterNamaKpiController extends Controller
{
    private $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index($areaKinerjaUtama)
    {
        $data['areaKinerjaUtama'] = MasterAreaKinerjaUtama::find($areaKinerjaUtama);

        if ($data['areaKinerjaUtama'] == null) {
            return abort(404);
        }

        return view('contents.kpi.master.namaKpi.index', $data);
    }

    public function store(MasterNamaKpiRequest $request, $areaKinerjaUtama)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::find($areaKinerjaUtama);

        if ($cekAreaKinerja == null) {
            return abort(404);
        }

        $saveData = DB::transaction(fn () => MasterNamaKpi::create([
            'area_kinerja_utama_id' => $areaKinerjaUtama,
            'nama' => $request->get('namaKpi'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Data Nama KPI Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Data Nama KPI Gagal ditambahkan');
    }

    public function edit($areaKinerjaUtama, $id)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::find($areaKinerjaUtama);

        if ($cekAreaKinerja == null) {
            return abort(404);
        }

        $namaKpi = MasterNamaKpi::find($id);

        if ($namaKpi == null) {
            return $this->helpers->retunJson(404, 'Data Nama KPI tidak ditemukan');
        }

        $dataNamaKpi = [
            'areaKinerjaUtamaId' => $namaKpi->area_kinerja_utama_id,
            'namaKpi' => $namaKpi->nama,
        ];

        return $this->helpers->retunJson(200, 'Data Nama KPI ditemukan', $dataNamaKpi);
    }

    public function update(MasterNamaKpiRequest $request, $areaKinerjaUtama, $id)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::find($areaKinerjaUtama);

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

        return $saveData
            ? $this->helpers->retunJson(200, 'Data Nama KPI Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Data Nama KPI Gagal diupdate');
    }

    public function destroy($areaKinerjaUtama, $id)
    {
        $cekAreaKinerja = MasterAreaKinerjaUtama::find($areaKinerjaUtama);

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

    public function listNamaKpi(Request $request, $areaKinerjaUtama)
    {
        $userLogin = Auth::user();

        $namaKpi = MasterNamaKpi::where('area_kinerja_utama_id', $areaKinerjaUtama)
            ->when($userLogin->user_type == 'App\Models\DataInstansi', function ($query) use ($userLogin) {
                return $query->whereHas('areaKinerjaUtama', function ($query) use ($userLogin) {
                    $query->where('instansi_id', $userLogin->user->instansi_id)
                        ->orWhere(function ($query) {
                            $query->where('instansi_id', null)
                                ->where('jenis_data', 'main');
                        })
                        ->withoutGlobalScope('cekInstansi');
                });
            })
            ->select('id', 'nama')
            ->get();

        return $namaKpi
            ? $this->helpers->retunJson(200, 'List Nama KPI ditemukan', $namaKpi)
            : $this->helpers->retunJson(404, 'List Nama KPI tidak ditemukan');
    }
}
