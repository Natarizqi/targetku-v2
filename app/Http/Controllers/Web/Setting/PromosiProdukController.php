<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Setting\FileImageUpload;
use App\Http\Requests\Setting\PromosiProdukRequest;
use App\Libraries\FileStorageLibrary;

use App\Models\PromosiProduk;

class PromosiProdukController extends Controller
{
    private const PATH_THUMBNAIL = 'private/promosi-produk/thumbnail/';

    private const PATH_THUMBNAIL_TEMP = 'private/promosi-produk/thumbnail/temp/';

    public function __construct(private readonly FileStorageLibrary $files) {}

    public function index()
    {
        return view('contents.setting.promosiProduk.index');
    }

    public function store(PromosiProdukRequest $request)
    {
        $item = DB::transaction(function () use ($request) {
            $promosi = PromosiProduk::create([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
            ]);
            $promosi->commitThumbnail($request->get('folderFile'));

            return $promosi;
        });

        return $item
            ? $this->jsonSuccess('Data Promosi Produk berhasil ditambahkan')
            : $this->jsonError('Data Promosi Produk gagal ditambahkan');
    }

    public function edit($id)
    {
        $promosiProduk = PromosiProduk::find($id);

        if (! $promosiProduk) {
            return $this->jsonError('Data Promosi Produk tidak ditemukan', 404);
        }

        return $this->jsonSuccess('Data Promosi Produk ditemukan', [
            'judul' => $promosiProduk->judul,
            'deskripsi' => $promosiProduk->deskripsi,
        ]);
    }

    public function update(PromosiProdukRequest $request, $id)
    {
        $promosi = PromosiProduk::find($id);

        if (! $promosi) {
            return $this->jsonError('Data Promosi Produk tidak ditemukan', 404);
        }

        $saved = DB::transaction(function () use ($promosi, $request) {
            $updated = $promosi->update([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
            ]);
            $promosi->commitThumbnail($request->get('folderFile'));

            return $updated;
        });

        return $saved
            ? $this->jsonSuccess('Data Promosi Produk berhasil diupdate')
            : $this->jsonError('Data Promosi Produk gagal diupdate');
    }

    public function destroy($id)
    {
        $promosi = PromosiProduk::find($id);

        if (! $promosi) {
            return $this->jsonError('Data Promosi Produk tidak ditemukan', 404);
        }

        $recordId = $promosi->id;

        DB::transaction(fn () => $promosi->delete());

        $this->files->deleteDirectory(self::PATH_THUMBNAIL, $recordId);

        return $this->jsonSuccess('Data Promosi Produk berhasil dihapus');
    }

    public function uploadFile(FileImageUpload $request)
    {
        $uploaded = $this->files->uploadTemp(
            $request->file('file-upload'),
            self::PATH_THUMBNAIL_TEMP,
            $request->get('folderFile')
        );

        return $this->jsonSuccess('File thumbnail berhasil diupload', ['filename' => $uploaded['filename']]);
    }

    public function hapusFile(Request $request)
    {
        $filename = (string) $request->get('filename');
        $deleted = $this->files->deleteTemp(self::PATH_THUMBNAIL_TEMP, $filename, $request->get('folderFile'));

        return $deleted
            ? $this->jsonSuccess('File thumbnail berhasil dihapus', ['filename' => $filename])
            : $this->jsonError('File thumbnail gagal dihapus', 400, ['filename' => $filename]);
    }

    public function hapusFileMain($promosiProdukId)
    {
        $promosi = PromosiProduk::find($promosiProdukId);

        if (! $promosi) {
            return $this->jsonError('File thumbnail tidak ditemukan', 404);
        }

        $thumb = $promosi->nama_thumbnail;
        $recordId = $promosi->id;

        DB::transaction(fn () => $promosi->update([
            'nama_thumbnail' => null,
            'type_thumbnail' => null,
            'ukuran_thumbnail' => null,
        ]));

        if ($thumb) {
            $this->files->deletePermanent(self::PATH_THUMBNAIL . $recordId, $thumb);
        }

        return $this->jsonSuccess('File thumbnail berhasil dihapus');
    }

    public function showFileMain($filename)
    {
        $promosi = PromosiProduk::where('nama_thumbnail', $filename)->first();

        if (! $promosi) {
            abort(404);
        }

        return $this->files->inlineImage(self::PATH_THUMBNAIL . $promosi->id, $promosi->nama_thumbnail);
    }
}
