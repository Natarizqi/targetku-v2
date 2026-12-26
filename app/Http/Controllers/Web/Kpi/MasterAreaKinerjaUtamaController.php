<?php

namespace App\Http\Controllers\Web\Kpi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Kpi\MasterAreaKinerjaUtamaRequest;

use App\Helpers\Helpers;

use App\Models\MasterAreaKinerjaUtama;
use App\Models\DataInstansi;

class MasterAreaKinerjaUtamaController extends Controller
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
    public function index()
    {
        $data['instansi'] = DataInstansi::select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get();
        $data['tahun'] = $this->helpers->generateTahun();

        return view('contents.kpi.master.areaKinerjaUtama.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MasterAreaKinerjaUtamaRequest $request)
    {
        $saveData = DB::transaction(fn () => MasterAreaKinerjaUtama::create([
            'nama' => $request->get('namaAreaKinerjaUtama'),
            'instansi_id' => $request->get('instansiId'),
            'tahun' => $request->get('tahun'),
            'jenis_data' => $request->get('jenisData') ? $request->get('jenisData') : 'other',
        ]));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Area Kinerja Utama Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Area Kinerja Utama Gagal ditambahkan');

        return $response;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
            'tahun' => $areaKinerjaUtama->tahun
        ];

        return $this->helpers->retunJson(200, 'Area Kinerja Utama ditemukan', $dataAreaKinerjaUtama);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Area Kinerja Utama Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Area Kinerja Utama Gagal diupdate');

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function listAreaKinerjaUtama(Request $request)
    {
        $userLogin = Auth::user();

        $areaKinerjaUtama = MasterAreaKinerjaUtama::select('id', 'nama')
            ->where('nama', 'LIKE', '%' . $request->get('search') . '%')
            ->withoutGlobalScope('cekInstansi')
            ->when($userLogin->user_type == 'App\Models\DataInstansi', function ($query) use ($userLogin) {
                return $query->where('instansi_id', $userLogin->user->instansi_id)
                    ->orWhere(function ($query) {
                        $query->where('instansi_id', NULL)
                            ->where('jenis_data', 'main');
                    });
            })
            ->paginate(15, ['*'], 'page', $request->get('page'));

        $areaKinerjaUtama ?
            $response = $this->helpers->retunJson(200, 'List Area Kinerja Utama ditemukan', $areaKinerjaUtama) :
            $response = $this->helpers->retunJson(404, 'List Area Kinerja Utama tidak ditemukan');

        return $response;
    }
}
