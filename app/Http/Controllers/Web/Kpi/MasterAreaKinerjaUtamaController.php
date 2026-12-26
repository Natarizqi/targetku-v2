<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Helpers\Helpers;
use App\Http\Requests\Kpi\MasterAreaKinerjaUtamaRequest;

use App\Models\DataInstansi;
use App\Models\MasterAreaKinerjaUtama;

class MasterAreaKinerjaUtamaController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
    }

    public function index()
    {
        $data['instansi'] = DataInstansi::select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get();
        $data['tahun'] = $this->helpers->generateTahun();

        return view('contents.kpi.master.areaKinerjaUtama.index', $data);
    }

    public function store(MasterAreaKinerjaUtamaRequest $request)
    {
        $saveData = DB::transaction(fn () => MasterAreaKinerjaUtama::create([
            'nama' => $request->get('namaAreaKinerjaUtama'),
            'instansi_id' => $request->get('instansiId'),
            'tahun' => $request->get('tahun'),
            'jenis_data' => $request->get('jenisData') ? $request->get('jenisData') : 'other',
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Area Kinerja Utama Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Area Kinerja Utama Gagal ditambahkan');
    }

    public function edit($id)
    {
        $areaKinerjaUtama = MasterAreaKinerjaUtama::find($id);

        if ($areaKinerjaUtama == null) {
            return $this->helpers->retunJson(404, 'Area Kinerja Utama tidak ditemukan');
        }

        $dataAreaKinerjaUtama = [
            'namaAreaKinerjaUtama' => $areaKinerjaUtama->nama,
            'instansiId' => $areaKinerjaUtama->instansi_id,
            'jenisData' => $areaKinerjaUtama->jenis_data,
            'tahun' => $areaKinerjaUtama->tahun,
        ];

        return $this->helpers->retunJson(200, 'Area Kinerja Utama ditemukan', $dataAreaKinerjaUtama);
    }

    public function update(MasterAreaKinerjaUtamaRequest $request, $id)
    {
        $areaKinerjaUtama = MasterAreaKinerjaUtama::find($id);

        if (! $areaKinerjaUtama) {
            return $this->helpers->retunJson(404, 'Area Kinerja Utama tidak ditemukan');
        }

        $saveData = DB::transaction(fn () => $areaKinerjaUtama->update([
            'nama' => $request->get('namaAreaKinerjaUtama'),
            'instansi_id' => $request->get('instansiId'),
            'tahun' => $request->get('tahun'),
            'jenis_data' => $request->get('jenisData') ? $request->get('jenisData') : 'other',
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Area Kinerja Utama Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Area Kinerja Utama Gagal diupdate');
    }

    public function destroy($id)
    {
        $areaKinerjaUtama = MasterAreaKinerjaUtama::where('id', $id)->withCount('dataKpi')->first();

        if ($areaKinerjaUtama) {
            if ($areaKinerjaUtama->data_kpi_count != 0) {
                return $this->helpers->retunJson(400, 'Data Area Kinerja Utama gagal dihapus karena sudah digunakan untuk membuat KPI.');
            }

            DB::transaction(fn () => $areaKinerjaUtama->delete());

            $response = $this->helpers->retunJson(200, 'Area Kinerja Utama Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Area Kinerja Utama Gagal dihapus');
        }

        return $response;
    }

    public function listAreaKinerjaUtama(Request $request)
    {
        $userLogin = Auth::user();

        $areaKinerjaUtama = MasterAreaKinerjaUtama::select('id', 'nama')
            ->where('nama', 'LIKE', '%' . $request->get('search') . '%')
            ->withoutGlobalScope('cekInstansi')
            ->when($userLogin->user_type == 'App\Models\DataInstansi', function ($query) use ($userLogin) {
                return $query->where('instansi_id', $userLogin->user->instansi_id)
                    ->orWhere(function ($query) {
                        $query->where('instansi_id', null)
                            ->where('jenis_data', 'main');
                    });
            })
            ->paginate(15, ['*'], 'page', $request->get('page'));

        return $areaKinerjaUtama
            ? $this->helpers->retunJson(200, 'List Area Kinerja Utama ditemukan', $areaKinerjaUtama)
            : $this->helpers->retunJson(404, 'List Area Kinerja Utama tidak ditemukan');
    }
}
