<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Http\Requests\Setting\PromosiProdukRequest;
use App\Http\Requests\Setting\FileImageUpload;

use App\Helpers\Helpers;

use App\Models\PromosiProduk;

class PromosiProdukController extends Controller
{
    public $pathFile = 'private/promosi-produk/thumbnail/';
    public $pathFileTemp = 'private/promosi-produk/thumbnail/temp/';

    public $helpers;
    public $promosiProduk;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->promosiProduk = new PromosiProduk;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('contents.setting.promosiProduk.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PromosiProdukRequest $request)
    {
        // Save Data
        $saveData = PromosiProduk::create([
            'judul' => $request->get('judul'),
            'deskripsi' => $request->get('deskripsi')
        ]);

        // Copy Semua File Dari Directory dan Simpan Ke Database
        $simpanFile = $this->promosiProduk->simpanFile($saveData->id, $request->get('folderFile'));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data Promosi Produk Berhasil ditambahkan') :
            $response = $this->helpers->retunJson(400, 'Data Promosi Produk Gagal ditambahkan');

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
        $promosiProduk = PromosiProduk::where('id', $id)
            ->first();

        if ($promosiProduk == null) {
            return $this->helpers->retunJson(404, 'Data Promosi Produk tidak ditemukan');
        }

        $dataPromosiProduk = [
            'judul' => $promosiProduk->judul,
            'deskripsi' => $promosiProduk->deskripsi
        ];

        return $this->helpers->retunJson(200, 'Data Promosi Produk ditemukan', $dataPromosiProduk);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(PromosiProdukRequest $request, $id)
    {
        $data = PromosiProduk::where('id', $id)->first();

        // Update Data
        $saveData = $data->update([
            'judul' => $request->get('judul'),
            'deskripsi' => $request->get('deskripsi')
        ]);

        // Copy Semua File Dari Directory dan Simpan Ke Database
        $simpanFile = $this->promosiProduk->simpanFile($id, $request->get('folderFile'));

        $saveData ?
            $response = $this->helpers->retunJson(200, 'Data Promosi Produk Berhasil diupdate') :
            $response = $this->helpers->retunJson(400, 'Data Promosi Produk Gagal diupdate');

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
        $promosiProduk = PromosiProduk::where('id', $id)->first();

        if ($promosiProduk) {
            if ($promosiProduk->nama_thumbnail != null) {
                $hapusFile = $this->promosiProduk->hapusFile($promosiProduk->id, $promosiProduk->nama_thumbnail);

                if ($hapusFile['code'] != '200') {
                    return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
                }
            }

            $promosiProduk->destroy($id);

            $response = $this->helpers->retunJson(200, 'Data Promosi Produk Berhasil dihapus');
        } else {
            $response = $this->helpers->retunJson(400, 'Data Promosi Produk Gagal dihapus');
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
    public function hapusFileMain($promosiProdukId)
    {
        $itemModul = $promosiProdukId;

        // Cek DB
        $promosiProduk = PromosiProduk::where('id', $itemModul)->first();

        if ($promosiProduk == null) {
            return $this->helpers->retunJson(400, 'File Thumbnail gagal dihapus');
        }

        $hapusFile = $this->promosiProduk->hapusFile($promosiProduk->id, $promosiProduk->nama_thumbnail);

        if ($hapusFile['code'] != '200') {
            return $this->helpers->retunJson($hapusFile['code'], $hapusFile['pesan']);
        }

        $promosiProduk->update([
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
        $promosiProduk = PromosiProduk::where('nama_thumbnail', $filename)->first();

        if ($promosiProduk == null) {
            return null;
        }

        $path = $promosiProduk->fileDownload;

        if ($path) {
            $file = Storage::get($path);

            return response($file, 200)->header('Content-Type', 'image/jpeg');
        } else {
            null;
        }
    }
}
