<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\MasterKategoriProgramKerjaRequest;

use App\Helpers\Helpers;

use App\Models\MasterKategoriProgramKerja;
use App\Models\DataInstansi;

class MasterKategoriProgramKerjaController extends Controller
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

        return view('contents.programKerja.master.kategoriProgramKerja.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MasterKategoriProgramKerjaRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $saveData = DB::transaction(fn () => MasterKategoriProgramKerja::create([
            'instansi_id' => $instansiId,
            'nama' => $request->get('namaKategori'),
        ]));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Job Role Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Job Role Gagal ditambahkan');

        return $response;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $kategoriProker = MasterKategoriProgramKerja::find($id);

        if ($kategoriProker == null) {
            return $this->helpers->retunJson(404, 'Job Role tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaKategori' => $kategoriProker->nama,
            'instansiId' => $kategoriProker->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Job Role ditemukan', $dataJenisPekerjaan);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $kategoriProker = MasterKategoriProgramKerja::find($id);

        if ($kategoriProker == null) {
            return $this->helpers->retunJson(404, 'Job Role tidak ditemukan');
        }

        $dataJenisPekerjaan = [
            'namaAreaKinerja' => $kategoriProker->nama,
            'instansiId' => $kategoriProker->instansi_id
        ];

        return $this->helpers->retunJson(200, 'Job Role ditemukan', $dataJenisPekerjaan);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MasterKategoriProgramKerjaRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $kategoriProker = MasterKategoriProgramKerja::find($id);

        $saveData = DB::transaction(fn () => MasterKategoriProgramKerja::where('id', $id)->update([
            'instansi_id' => $instansiId,
            'nama' => $request->get('namaKategori'),
        ]));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Job Role Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Job Role Gagal diupdate');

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
        $kategoriProker = MasterKategoriProgramKerja::where('id', $id)->withCount('programKerja')->first();

        if ($kategoriProker) {
            if ($kategoriProker->program_kerja_count != 0) {
                return $this->helpers->retunJson(400, 'Data Job Role gagal dihapus karena sudah digunakan untuk membuat Program Kerja.');
            }

            DB::transaction(fn () => $kategoriProker->delete());

            $response = $this->helpers->retunJson(200, 'Job Role Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Job Role Gagal dihapus');
        }

        return $response;
    }
}
