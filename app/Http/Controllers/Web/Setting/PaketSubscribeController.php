<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Setting\PaketSubscribeRequest;
use App\Models\MasterSubscribe;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Validator;

class PaketSubscribeController extends Controller
{
    public $helpers;

    public function __construct()
    {
        $this->helpers = new \App\Helpers\Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('contents.setting.paketSubscribe.index', [
            'instansi' => \App\Models\DataInstansi::withoutGlobalScope('statusAktif')->orderBy('nama_instansi')->get(['id', 'nama_instansi']),
        ]);
    }

    public function store(PaketSubscribeRequest $request)
    {
        $saveData = DB::transaction(fn () => MasterSubscribe::create([
            'nama_paket' => $request->get('namaPaket'),
            'lama_masa_subscribe' => $request->get('lamaMasaSubscribe'),
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Paket Subscribe Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Paket Subscribe Gagal ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $term = MasterSubscribe::where('id', $id)->first();

        $term ?
            $response = $this->helpers->retunJson(200, 'Paket Subscribe ditemukan', $term) :
            $response = $this->helpers->retunJson(404, 'Paket Subscribe tidak ditemukan');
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
        $term = MasterSubscribe::where('id', $id)->first();

        $term ?
            $response = $this->helpers->retunJson(200, 'Paket Subscribe ditemukan', $term) :
            $response = $this->helpers->retunJson(404, 'Paket Subscribe tidak ditemukan');

        return $response;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PaketSubscribeRequest $request, $id)
    {
        $saveData = DB::transaction(fn () => MasterSubscribe::where('id', $id)->update([
            'nama_paket' => $request->namaPaket,
            'lama_masa_subscribe' => $request->lamaMasaSubscribe,
        ]));

        return $saveData
            ? $this->helpers->retunJson(200, 'Paket Subscribe Berhasil Diperbarui')
            : $this->helpers->retunJson(400, 'Paket Subscribe Gagal Diperbarui');
    }

    public function destroy($id)
    {
        $term = MasterSubscribe::find($id);
        if (! $term) {
            return $this->helpers->retunJson(404, 'Paket Subscribe tidak ditemukan');
        }

        DB::transaction(fn () => $term->delete());

        return $this->helpers->retunJson(200, 'Paket Subscribe Berhasil dihapus');
    }
}
