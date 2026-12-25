<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Setting\PanduanSistemRequest;
use App\Http\Requests\Setting\FileImageUpload;

use App\Helpers\Helpers;

use App\Models\PanduanSistem;
use App\Models\PanduanSistemFile;

class PanduanSistemController extends Controller
{
    public $pathFile = 'private/panduan-sistem/thumbnail/';
    public $pathFileTemp = 'private/panduan-sistem/thumbnail/temp/';

    public $helpers;
    public $panduanSistem;
    public $panduanSistemFile;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->panduanSistem = new PanduanSistem;
        $this->panduanSistemFile = new PanduanSistemFile;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('contents.setting.panduanSistem.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PanduanSistemRequest $request)
    {
        try {
            DB::beginTransaction();

            // Save Data
            $saveData = PanduanSistem::create([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi')
            ]);

            // Copy Semua File Dari Directory dan Simpan Ke Database
            $simpanFile = $this->panduanSistem->simpanFile($saveData->id, $request->get('folderFile'));
            $simpanLampiran = $this->panduanSistemFile->simpanFileLampiran($saveData->id, $request->get('folderLampiran'));

            DB::commit();

            return $this->helpers->retunJson(200, 'Data Panduan Sistem Berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Panduan Sistem Gagal ditambahkan');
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
        $panduanSistem = PanduanSistem::where('id', $id)
            ->first();

        if ($panduanSistem == null) {
            return $this->helpers->retunJson(404, 'Data Panduan Sistem tidak ditemukan');
        }

        $dataPanduanSistem = [
            'judul' => $panduanSistem->judul,
            'deskripsi' => $panduanSistem->deskripsi
        ];

        return $this->helpers->retunJson(200, 'Data Panduan Sistem ditemukan', $dataPanduanSistem);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PanduanSistemRequest $request, $id)
    {
        $data = PanduanSistem::where('id', $id)->first();

        try {
            DB::beginTransaction();

            // Update Data
            $saveData = $data->update([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
                'unggulan' => $request->get('unggulanType')
            ]);

            // Copy Semua File Dari Directory dan Simpan Ke Database
            $simpanFile = $this->panduanSistem->simpanFile($id, $request->get('folderFile'));
            $simpanFileLampiran = $this->panduanSistemFile->simpanFileLampiran($id, $request->get('folderLampiran'));

            DB::commit();

            return $this->helpers->retunJson(200, 'Data Panduan Sistem Berhasil diupdate');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data Panduan Sistem Gagal diupdate');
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
        $panduanSistem = PanduanSistem::where('id', $id)->with('lampiranFile')->first();

        if ($panduanSistem) {
            try {
                DB::beginTransaction();

                if ($panduanSistem->nama_thumbnail != null) {
                    $hapusFile = $this->panduanSistem->hapusFile($panduanSistem->id, $panduanSistem->nama_thumbnail);

                    if ($hapusFile['code'] != '200') {
                        return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
                    }
                }

                if ($panduanSistem->lampiranFile->isNotEmpty()) {
                    $hapusFile = $this->panduanSistemFile->hapusFileLampiranAll($panduanSistem->id);

                    if ($hapusFile['code'] != '200') {
                        return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
                    }
                }

                $panduanSistem->destroy($id);

                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();

                return $this->helpers->retunJson(400, 'Data Panduan Sistem Gagal dihapus');
            }

            $response = $this->helpers->retunJson(200, 'Data Panduan Sistem Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Data Panduan Sistem Gagal dihapus');
        }

        return $response;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function uploadFile(FileImageUpload $request)
    {
        // Temp Folder
        $tempFolder = $request->get('folderFile');
        $originalName = $request->file('file-upload')->getClientOriginalName();

        $filename = Str::random(15) . '-' . $originalName;

        $request->file('file-upload')->storeAs($this->pathFileTemp . $tempFolder . '/', $filename);

        return $this->helpers->retunJson(200, 'File Thumbnail berhasil diupload', ['filename' => $filename]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function hapusFile(Request $request)
    {
        $urlFile = $request->get('filename');
        $folderFileTemp = $request->get('folderFile');

        $folderFileTemp = $this->pathFileTemp . $folderFileTemp . '/' . $urlFile;

        if (!(Storage::exists($folderFileTemp))) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $hapusFolderTemp = Storage::delete($folderFileTemp);

        // Hapus Folder Jika Kosong
        $semuaFile = Storage::files($this->pathFileTemp . $folderFileTemp);

        if (count($semuaFile) == 0) {
            Storage::deleteDirectory($this->pathFileTemp . $folderFileTemp);
        }

        $hapusFolderTemp ?
            $response = $this->helpers->retunJson(200, 'File Thumbnail berhasil dihapus', ['filename' => $urlFile]) :
            $response = $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus', ['filename' => $urlFile]);

        return $response;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function hapusFileMain($panduanSistemId)
    {
        $itemModul = $panduanSistemId;

        // Cek DB
        $panduanSistem = PanduanSistem::where('id', $itemModul)->first();

        if ($panduanSistem == null) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $hapusFile = $this->panduanSistem->hapusFile($panduanSistem->id, $panduanSistem->nama_thumbnail);

        if ($hapusFile['code'] != '200') {
            return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
        }

        $panduanSistem->update([
            'nama_thumbnail' => null,
            'type_thumbnail' => null,
            'ukuran_thumbnail' => null,
        ]);

        return $this->helpers->retunJson(200, 'File Thumbnail berhasil dihapus');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showFileMain($filename)
    {
        // Cek DB
        $panduanSistem = PanduanSistem::where('nama_thumbnail', $filename)->first();

        if ($panduanSistem == null) {
            return null;
        }

        $path = $panduanSistem->fileDownload;

        if ($path) {
            $file = Storage::get($path);

            return response($file, 200)->header('Content-Type', 'image/jpeg');
        } else {
            null;
        }
    }
}
