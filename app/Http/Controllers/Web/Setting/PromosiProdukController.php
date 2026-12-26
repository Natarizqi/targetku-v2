<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $saveData = DB::transaction(function () use ($request) {
            $item = PromosiProduk::create([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
            ]);
            $this->promosiProduk->simpanFile($item->id, $request->get('folderFile'));

            return $item;
        });

        return $saveData
            ? $this->helpers->retunJson(200, 'Data Promosi Produk Berhasil ditambahkan')
            : $this->helpers->retunJson(400, 'Data Promosi Produk Gagal ditambahkan');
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
        $data = PromosiProduk::find($id);
        if (! $data) {
            return $this->helpers->retunJson(404, 'Data Promosi Produk tidak ditemukan');
        }

        $saveData = DB::transaction(function () use ($data, $request, $id) {
            $updated = $data->update([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
            ]);
            $this->promosiProduk->simpanFile($id, $request->get('folderFile'));

            return $updated;
        });

        return $saveData
            ? $this->helpers->retunJson(200, 'Data Promosi Produk Berhasil diupdate')
            : $this->helpers->retunJson(400, 'Data Promosi Produk Gagal diupdate');
    }

    public function destroy($id)
    {
        $promosiProduk = PromosiProduk::find($id);
        if (! $promosiProduk) {
            return $this->helpers->retunJson(404, 'Data Promosi Produk tidak ditemukan');
        }

        $thumb = $promosiProduk->nama_thumbnail;
        $recordId = $promosiProduk->id;

        DB::transaction(fn () => $promosiProduk->delete());

        if ($thumb !== null) {
            $this->promosiProduk->hapusFile($recordId, $thumb);
        }

        return $this->helpers->retunJson(200, 'Data Promosi Produk Berhasil dihapus');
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

        $thumb = $promosiProduk->nama_thumbnail;
        $recordId = $promosiProduk->id;

        DB::transaction(fn () => $promosiProduk->update([
            'nama_thumbnail' => null,
            'type_thumbnail' => null,
            'ukuran_thumbnail' => null,
        ]));

        if ($thumb) {
            $this->promosiProduk->hapusFile($recordId, $thumb);
        }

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
