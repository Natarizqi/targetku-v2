<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Requests\Setting\LampiranFileRequest;

use App\Helpers\Helpers;

use App\Models\PanduanSistem;
use App\Models\PanduanSistemFile;

class PanduanSistemFileLampiranController extends Controller
{
    public $pathLampiran = 'private/panduan-sistem/lampiran/';
    public $pathLampiranTemp = 'private/panduan-sistem/lampiran/temp/';

    public $helpers;
    public $panduanSistem;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->panduanSistem = new PanduanSistem;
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
    public function hapusLampiranFileMain(Request $request, $bonusId)
    {
        $itemModul = $request->get('item');

        // Cek DB
        $lampiran = PanduanSistemFile::where('id', $itemModul)->first();

        if ($lampiran == null) {
            return $this->helpers->retunJson(400, 'Lampiran gagal dihapus');
        }

        $location = $lampiran->panduan_sistem_id;
        $filename = $lampiran->nama_dokumen;

        $lampiranPath = $this->pathLampiran . $location . '/' . $filename;

        if (!(Storage::exists($lampiranPath))) {
            return $this->helpers->retunJson(400, 'Lampiran gagal dihapus');
        }

        $lampiran->destroy($itemModul);
        $hapusDokumenPendukung = Storage::delete($lampiranPath);

        $hapusDokumenPendukung ?
            $response = $this->helpers->retunJson(200, 'Lampiran berhasil dihapus') :
            $response = $this->helpers->retunJson(400, 'Lampiran gagal dihapus');

        return $response;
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
        $lampiran = PanduanSistemFile::where('nama_dokumen', $filename)->first();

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
