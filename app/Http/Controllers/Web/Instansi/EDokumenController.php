<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Instansi\EDokumenRequest;
use App\Http\Requests\Setting\LampiranFileRequest;

use App\Helpers\Helpers;

use App\Models\EDokumen;
use App\Models\DataInstansi;

class EDokumenController extends Controller
{
    public $pathLampiran = 'private/e-dokumen/lampiran/';
    public $pathLampiranTemp = 'private/e-dokumen/lampiran/temp/';

    public $helpers;
    public $eDokumen;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->eDokumen = new eDokumen;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['instansi'] = DataInstansi::get();

        return view('contents.instansi.eDokumen.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EDokumenRequest $request)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        try {
            DB::beginTransaction();
            // Save Data
            $saveData = EDokumen::create([
                'nama' => $request->get('namaDokumen'),
                'instansi_id' => $instansiId,
            ]);

            // Copy Semua File Dari Directory dan Simpan Ke Database
            $simpanFile = $this->eDokumen->simpanFileLampiran($saveData->id, $request->get('folderLampiran'));

            DB::commit();

            return $this->helpers->retunJson(200, 'Data E Dokumen Berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data E Dokumen Gagal ditambahkan');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $eDokumen = EDokumen::where('id', $id)
            ->with('instansi')
            ->first();

        if ($eDokumen == null) {
            return $this->helpers->retunJson(404, 'Data E Dokumen tidak ditemukan');
        }

        $dataEDokumen = [
            'namaDokumen' => $eDokumen->nama,
            'instansiId' => $eDokumen->instansi_id,
        ];

        return $this->helpers->retunJson(200, 'Data E Dokumen ditemukan', $dataEDokumen);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(EDokumenRequest $request, $id)
    {
        // Jika Login Sebagai Super Admin
        if (Auth::user()->user_type != 'App\Models\Admin') {
            $instansiId = Auth::user()->user->instansi_id;
        } else {
            $instansiId = $request->get('instansiId');
        }

        $data = EDokumen::where('id', $id)->first();

        try {
            DB::beginTransaction();

            // Update Data
            $saveData = $data->update([
                'nama' => $request->get('namaDokumen'),
                'instansi_id' => $instansiId,
            ]);

            // Copy Semua File Dari Directory dan Simpan Ke Database
            $simpanFile = $this->eDokumen->simpanFileLampiran($id, $request->get('folderLampiran'));

            DB::commit();

            return $this->helpers->retunJson(200, 'Data E Dokumen Berhasil diupdate');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data E Dokumen Gagal diupdate');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $eDokumen = EDokumen::where('id', $id)->first();

        if ($eDokumen) {
            try {
                DB::beginTransaction();

                if ($eDokumen->nama_dokumen != null) {
                    $hapusLampiran = $this->eDokumen->hapusLampiran($eDokumen->id, $eDokumen->nama_dokumen);

                    if ($hapusLampiran['code'] != '200') {
                        return $this->helpers->retunJson($hapusLampiran['code'], $hapusLampiran['pesan']);
                    }
                }

                $eDokumen->destroy($id);

                DB::commit();

                return $this->helpers->retunJson(200, 'Data E Dokumen Berhasil dihapus');
            } catch (\Throwable $th) {
                DB::rollBack();

                return $this->helpers->retunJson(400, 'Data E Dokumen Gagal dihapus');
            }

            $response = $this->helpers->retunJson(200, 'Data E Dokumen Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Data E Dokumen Gagal dihapus');
        }

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function uploadLampiranFile(LampiranFileRequest $request)
    {
        // Temp Folder
        $tempFolder = $request->get('folderLampiran');
        $originalName = $request->file('lampiran-file')->getClientOriginalName();

        $filename = Str::random(15) . '-' . $originalName;

        $request->file('lampiran-file')->storeAs($this->pathLampiranTemp . $tempFolder . '/', $filename);

        return $this->helpers->retunJson(200, 'Lampiran berhasil diupload', ['filename' => $filename]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function hapusLampiranFile(Request $request)
    {
        $urlFile = $request->get('filename');
        $folderFileTemp = $request->get('folderLampiran');

        $folderLampiranTemp = $this->pathLampiranTemp . $folderFileTemp . '/' . $urlFile;

        if (!(Storage::exists($folderLampiranTemp))) {
            return $this->helpers->retunJson(400, 'File Lampiran gagal dihapus');
        }

        $hapusFolderTemp = Storage::delete($folderLampiranTemp);

        // Hapus Folder Jika Kosong
        $semuaFile = Storage::files($this->pathLampiranTemp . $folderFileTemp);

        if (count($semuaFile) == 0) {
            Storage::deleteDirectory($this->pathLampiranTemp . $folderFileTemp);
        }

        $hapusFolderTemp ?
            $response = $this->helpers->retunJson(200, 'File Lampiran berhasil dihapus', ['filename' => $urlFile]) :
            $response = $this->helpers->retunJson(400, 'File Lampiran gagal dihapus', ['filename' => $urlFile]);

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function hapusLampiranFileMain(Request $request, $filename)
    {
        $itemModul = $filename;

        // Cek DB
        $lampiran = EDokumen::where('nama_dokumen', $itemModul)->first();

        if ($lampiran == null) {
            return $this->helpers->retunJson(400, 'Lampiran gagal dihapus');
        }

        $hapusLampiran = $this->eDokumen->hapusLampiran($lampiran->id, $lampiran->nama_dokumen);

        if ($hapusLampiran['code'] != '200') {
            return $this->helpers->retunJson($hapusLampiran['code'], $hapusLampiran['pesan']);
        }

        $lampiran->update([
            'nama_dokumen' => null,
            'type_dokumen' => null,
            'ukuran_dokumen' => null,
        ]);

        return $this->helpers->retunJson(200, 'Lampiran berhasil dihapus');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showLampiranMain($filename)
    {
        // Cek DB
        $lampiran = EDokumen::where('nama_dokumen', $filename)->first();

        if ($lampiran == null) {
            return abort(404);
        }

        $path = $lampiran->lampiranDownload;

        if ($path) {
            return Storage::download($path);
        } else {
            abort(404);
        }
    }
}
