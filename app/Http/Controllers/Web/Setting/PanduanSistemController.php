<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Helpers\Helpers;
use App\Http\Requests\Setting\FileImageUpload;
use App\Http\Requests\Setting\PanduanSistemRequest;

use App\Models\PanduanSistem;
use App\Models\PanduanSistemFile;

class PanduanSistemController extends Controller
{
    public $pathFile = 'private/panduan-sistem/thumbnail/';

    public $pathFileTemp = 'private/panduan-sistem/thumbnail/temp/';

    public $helpers;

    public $panduanSistem;

    public $panduanSistemFile;

    public function __construct()
    {
        $this->helpers = Helpers::instance();
        $this->panduanSistem = new PanduanSistem;
        $this->panduanSistemFile = new PanduanSistemFile;
    }

    public function index()
    {
        return view('contents.setting.panduanSistem.index');
    }

    public function store(PanduanSistemRequest $request)
    {
        try {
            DB::beginTransaction();

            // Save Data
            $saveData = PanduanSistem::create([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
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

    public function edit($id)
    {
        $panduanSistem = PanduanSistem::where('id', $id)
            ->first();

        if ($panduanSistem == null) {
            return $this->helpers->retunJson(404, 'Data Panduan Sistem tidak ditemukan');
        }

        $dataPanduanSistem = [
            'judul' => $panduanSistem->judul,
            'deskripsi' => $panduanSistem->deskripsi,
        ];

        return $this->helpers->retunJson(200, 'Data Panduan Sistem ditemukan', $dataPanduanSistem);
    }

    public function update(PanduanSistemRequest $request, $id)
    {
        $data = PanduanSistem::find($id);

        try {
            DB::beginTransaction();

            // Update Data
            $saveData = $data->update([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
                'unggulan' => $request->get('unggulanType'),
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

    public function destroy($id)
    {
        $panduanSistem = PanduanSistem::with('lampiranFile')->find($id);

        if (! $panduanSistem) {
            return $this->helpers->retunJson(404, 'Data Panduan Sistem tidak ditemukan');
        }

        $recordId = $panduanSistem->id;
        $thumb = $panduanSistem->nama_thumbnail;
        $hasLampiran = $panduanSistem->lampiranFile->isNotEmpty();

        DB::transaction(fn () => $panduanSistem->delete());

        if ($thumb !== null) {
            $this->panduanSistem->hapusFile($recordId, $thumb);
        }

        if ($hasLampiran) {
            $this->panduanSistemFile->hapusFileLampiranAll($recordId);
        }

        return $this->helpers->retunJson(200, 'Data Panduan Sistem Berhasil dihapus');
    }

    public function uploadFile(FileImageUpload $request)
    {
        // Temp Folder
        $tempFolder = $request->get('folderFile');
        $originalName = $request->file('file-upload')->getClientOriginalName();

        $filename = Str::random(15) . '-' . $originalName;

        $request->file('file-upload')->storeAs($this->pathFileTemp . $tempFolder . '/', $filename);

        return $this->helpers->retunJson(200, 'File Thumbnail berhasil diupload', ['filename' => $filename]);
    }

    public function hapusFile(Request $request)
    {
        $urlFile = $request->get('filename');
        $folderFileTemp = $request->get('folderFile');

        $folderFileTemp = $this->pathFileTemp . $folderFileTemp . '/' . $urlFile;

        if (! (Storage::exists($folderFileTemp))) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $hapusFolderTemp = Storage::delete($folderFileTemp);

        // Hapus Folder Jika Kosong
        $semuaFile = Storage::files($this->pathFileTemp . $folderFileTemp);

        if (count($semuaFile) == 0) {
            Storage::deleteDirectory($this->pathFileTemp . $folderFileTemp);
        }

        return $hapusFolderTemp
            ? $this->helpers->retunJson(200, 'File Thumbnail berhasil dihapus', ['filename' => $urlFile])
            : $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus', ['filename' => $urlFile]);
    }

    public function hapusFileMain($panduanSistemId)
    {
        $itemModul = $panduanSistemId;

        // Cek DB
        $panduanSistem = PanduanSistem::find($itemModul);

        if ($panduanSistem == null) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $thumb = $panduanSistem->nama_thumbnail;
        $recordId = $panduanSistem->id;

        DB::transaction(fn () => $panduanSistem->update([
            'nama_thumbnail' => null,
            'type_thumbnail' => null,
            'ukuran_thumbnail' => null,
        ]));

        if ($thumb) {
            $this->panduanSistem->hapusFile($recordId, $thumb);
        }

        return $this->helpers->retunJson(200, 'File Thumbnail berhasil dihapus');
    }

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
        }
    }
}
