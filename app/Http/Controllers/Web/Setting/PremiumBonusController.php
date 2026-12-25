<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Requests\Setting\PremiumBonusRequest;
use App\Http\Requests\Setting\FileImageUpload;

use App\Helpers\Helpers;

use App\Models\PremiumBonus;
use App\Models\PremiumBonusFile;

class PremiumBonusController extends Controller
{
    public $pathFile = 'private/premium-bonus/thumbnail/';
    public $pathFileTemp = 'private/premium-bonus/thumbnail/temp/';

    public $helpers;
    public $premiumBonus;
    public $premiumBonusFile;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->premiumBonus = new PremiumBonus;
        $this->premiumBonusFile = new PremiumBonusFile;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('contents.setting.premiumBonus.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PremiumBonusRequest $request)
    {
        // Save Data
        $saveData = PremiumBonus::create([
            'judul' => $request->get('judulBonus'),
            'deskripsi' => $request->get('deskripsiBonus'),
            'unggulan' => $request->get('unggulanType')
        ]);

        // Copy Semua File Dari Directory dan Simpan Ke Database
        $simpanFile = $this->premiumBonus->simpanFile($saveData->id, $request->get('folderFile'));
        $simpanLampiran = $this->premiumBonusFile->simpanFileLampiran($saveData->id, $request->get('folderLampiran'));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data Premium Bonus Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Data Premium Bonus Gagal ditambahkan');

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
        $premiumBonus = PremiumBonus::where('id', $id)
            ->first();

        if ($premiumBonus == null) {
            return $this->helpers->retunJson(404, 'Data Premium Bonus tidak ditemukan');
        }

        $dataPremiumBonus = [
            'judulBonus' => $premiumBonus->judul,
            'deskripsiBonus' => $premiumBonus->deskripsi,
            'unggulanType' => $premiumBonus->unggulan
        ];

        return $this->helpers->retunJson(200, 'Data Premium Bonus ditemukan', $dataPremiumBonus);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PremiumBonusRequest $request, $id)
    {
        $data = PremiumBonus::where('id', $id)->first();

        // Update Data
        $saveData = $data->update([
            'judul' => $request->get('judulBonus'),
            'deskripsi' => $request->get('deskripsiBonus'),
            'unggulan' => $request->get('unggulanType')
        ]);

        // Copy Semua File Dari Directory dan Simpan Ke Database
        $simpanFile = $this->premiumBonus->simpanFile($id, $request->get('folderFile'));
        $simpanFileLampiran = $this->premiumBonusFile->simpanFileLampiran($id, $request->get('folderLampiran'));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data Premium Bonus Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Data Premium Bonus Gagal diupdate');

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
        $premiumBonus = PremiumBonus::where('id', $id)->with('lampiranFile')->first();

        if ($premiumBonus) {
            if ($premiumBonus->nama_thumbnail != null) {
                $hapusFile = $this->premiumBonus->hapusFile($premiumBonus->id, $premiumBonus->nama_thumbnail);

                if ($hapusFile['code'] != '200') {
                    return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
                }
            }

            if ($premiumBonus->lampiranFile->isNotEmpty()) {
                $hapusFile = $this->premiumBonusFile->hapusFileLampiranAll($premiumBonus->id);

                if ($hapusFile['code'] != '200') {
                    return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
                }
            }

            $premiumBonus->destroy($id);

            $response = $this->helpers->retunJson(200, 'Data Premium Bonus Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Data Premium Bonus Gagal dihapus');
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
    public function hapusFileMain($premiumBonusId)
    {
        $itemModul = $premiumBonusId;

        // Cek DB
        $premiumBonus = PremiumBonus::where('id', $itemModul)->first();

        if ($premiumBonus == null) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $hapusFile = $this->premiumBonus->hapusFile($premiumBonus->id, $premiumBonus->nama_thumbnail);

        if ($hapusFile['code'] != '200') {
            return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
        }

        $premiumBonus->update([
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
        $premiumBonus = PremiumBonus::where('nama_thumbnail', $filename)->first();

        if ($premiumBonus == null) {
            return null;
        }

        $path = $premiumBonus->fileDownload;

        if ($path) {
            $file = Storage::get($path);

            return response($file, 200)->header('Content-Type', 'image/jpeg');
        } else {
            null;
        }
    }
}
