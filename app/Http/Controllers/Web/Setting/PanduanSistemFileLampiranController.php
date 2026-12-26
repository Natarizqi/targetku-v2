<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Helpers\Helpers;
use App\Http\Requests\Setting\LampiranFileRequest;

use App\Models\PanduanSistem;
use App\Models\PanduanSistemFile;

class PanduanSistemFileLampiranController extends Controller
{
    public $pathLampiran = 'private/panduan-sistem/lampiran/';

    public $pathLampiranTemp = 'private/panduan-sistem/lampiran/temp/';

    public $helpers;

    public $panduanSistem;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
        $this->panduanSistem = new PanduanSistem;
    }

    public function uploadLampiranFile(LampiranFileRequest $request)
    {
        // Temp Folder
        $tempFolder = $request->get('folderLampiran');
        $originalName = $request->file('lampiran-file')->getClientOriginalName();

        $filename = Str::random(15) . '-' . $originalName;

        $request->file('lampiran-file')->storeAs($this->pathLampiranTemp . $tempFolder . '/', $filename);

        return $this->helpers->retunJson(200, 'Lampiran berhasil diupload', ['filename' => $filename]);
    }

    public function hapusLampiranFile(Request $request)
    {
        $urlFile = $request->get('filename');
        $folderFileTemp = $request->get('folderLampiran');

        $folderLampiranTemp = $this->pathLampiranTemp . $folderFileTemp . '/' . $urlFile;

        if (! (Storage::exists($folderLampiranTemp))) {
            return $this->helpers->retunJson(400, 'File Lampiran gagal dihapus');
        }

        $hapusFolderTemp = Storage::delete($folderLampiranTemp);

        // Hapus Folder Jika Kosong
        $semuaFile = Storage::files($this->pathLampiranTemp . $folderFileTemp);

        if (count($semuaFile) == 0) {
            Storage::deleteDirectory($this->pathLampiranTemp . $folderFileTemp);
        }

        return $hapusFolderTemp
            ? $this->helpers->retunJson(200, 'File Lampiran berhasil dihapus', ['filename' => $urlFile])
            : $this->helpers->retunJson(400, 'File Lampiran gagal dihapus', ['filename' => $urlFile]);
    }

    public function hapusLampiranFileMain(Request $request, $bonusId)
    {
        $itemModul = $request->get('item');

        // Cek DB
        $lampiran = PanduanSistemFile::find($itemModul);

        if ($lampiran == null) {
            return $this->helpers->retunJson(400, 'Lampiran gagal dihapus');
        }

        $location = $lampiran->panduan_sistem_id;
        $filename = $lampiran->nama_dokumen;

        $lampiranPath = $this->pathLampiran . $location . '/' . $filename;

        DB::transaction(fn () => $lampiran->delete());

        if (Storage::exists($lampiranPath)) {
            Storage::delete($lampiranPath);
        }

        return $this->helpers->retunJson(200, 'Lampiran berhasil dihapus');
    }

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
