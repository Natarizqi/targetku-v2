<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        $saveData = DB::transaction(fn () => SistemParameter::updateOrCreate(
            ['nama_parameter' => $request['namaParameter']],
            [
                'nama_parameter' => $request->get('namaParameter'),
                'kategori_parameter' => $request->get('kategoriParameter'),
                'isi' => $request->get('isi'),
            ]
        ));

        return $saveData
            ? $this->helpers->retunJson(200, 'Pesan Sistem Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Pesan Sistem Gagal ditambahkan');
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
        $pesanSistem = SistemParameter::find($id);
        if (! $pesanSistem) {
            return $this->helpers->retunJson(404, 'Pesan Sistem tidak ditemukan');
        }

        $saveData = DB::transaction(fn () => $pesanSistem->update([
            'nama_parameter' => $request->namaParameter,
            'kategori_parameter' => $pesanSistem->kategori_parameter ?? 'pesan_sistem',
            'isi' => $request->isi,
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Pesan Sistem Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Pesan Sistem Gagal diupdate');
    }

    public function destroy($id)
    {
        $pesanSistem = SistemParameter::find($id);
        if (! $pesanSistem) {
            return $this->helpers->retunJson(404, 'Pesan Sistem tidak ditemukan');
        }

        DB::transaction(fn () => $pesanSistem->delete());

        return $this->helpers->retunJson(200, 'Pesan Sistem Berhasil dihapus');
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
