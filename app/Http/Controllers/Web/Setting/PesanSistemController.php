<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

use App\Http\Requests\Setting\PesanSistemRequest;

use App\Helpers\Helpers;

use App\Models\SistemParameter;

class PesanSistemController extends Controller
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
        $pesanSistem = SistemParameter::where('kategori_parameter', 'pesan_sistem')->get();
        $namaPesan = $this->listJudulPesanSistem();
        return view('contents.setting.pesanSistem.index', compact('pesanSistem', 'namaPesan'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PesanSistemRequest $request)
    {
        // Save Data
        $saveData = SistemParameter::updateOrCreate(
            ['nama_parameter' => $request['namaParameter']],
            [
                'nama_parameter' => $request->get('namaParameter'),
                'kategori_parameter' => $request->get('kategoriParameter'),
                'isi' => $request->get('isi')
            ]
        );

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Pesan Sistem Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Pesan Sistem Gagal ditambahkan');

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
        $pesanSistem = SistemParameter::where('id', $id)->first();

        if ($pesanSistem == null) {
            return $this->helpers->retunJson(404, 'Pesan Sistem tidak ditemukan');
        }

        $pesanSistem = [
            'namaParameter' => $pesanSistem->nama_parameter,
            'kategoriParameter' => $pesanSistem->kategori_parameter,
            'isi' => $pesanSistem->isi
        ];

        return $this->helpers->retunJson(200, 'Pesan Sistem ditemukan', $pesanSistem);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pesanSistem = SistemParameter::where('id', $id)->first();

        if ($pesanSistem == null) {
            return $this->helpers->retunJson(404, 'Pesan Sistem tidak ditemukan');
        }

        $pesanSistem = [
            'namaParameter' => $pesanSistem->nama_parameter,
            'kategoriParameter' => $pesanSistem->kategori_parameter,
            'isi' => $pesanSistem->isi
        ];

        return $this->helpers->retunJson(200, 'Pesan Sistem ditemukan', $pesanSistem);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PesanSistemRequest $request, $id)
    {
        $pesanSistem = SistemParameter::where('id', $id)->first();

        // Update Data
        $saveData = SistemParameter::where('id', $id)
            ->update([
                'nama_parameter' => $request->namaParameter,
                'kategori_parameter' => $pesanSistem?->kategori_parameter ?? 'pesan_sistem',
                'isi' => $request->isi
            ]);

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Pesan Sistem Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Pesan Sistem Gagal diupdate');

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
        $pesanSistem = SistemParameter::where('id', $id)->first();

        if ($pesanSistem) {
            $pesanSistem->destroy($id);

            $response = $this->helpers->retunJson(200, 'Pesan Sistem Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Pesan Sistem Gagal dihapus');
        }

        return $response;
    }
    public function listJudulPesanSistem()
    {
        $list = [
            [
                'judul' => 'Pesan User Nonaktif',
                'nama_parameter' => 'pesan_user_nonaktif'
            ],
            [
                'judul' => 'Pengumuman Singkat',
                'nama_parameter' => 'pengumuman_singkat'
            ]
        ];
        return $list;
    }
}
