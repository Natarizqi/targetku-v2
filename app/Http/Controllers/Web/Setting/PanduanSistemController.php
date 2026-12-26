<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Setting\FileImageUpload;
use App\Http\Requests\Setting\PanduanSistemRequest;
use App\Libraries\FileStorageLibrary;

use App\Models\PanduanSistem;
use App\Models\PanduanSistemFile;

class PanduanSistemController extends Controller
{
    private const PATH_THUMBNAIL = 'private/panduan-sistem/thumbnail/';

    private const PATH_THUMBNAIL_TEMP = 'private/panduan-sistem/thumbnail/temp/';

    public function __construct(private readonly FileStorageLibrary $files) {}

    public function index()
    {
        return view('contents.setting.panduanSistem.index');
    }

    public function store(PanduanSistemRequest $request)
    {
        $item = DB::transaction(function () use ($request) {
            $panduan = PanduanSistem::create([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
            ]);
            $panduan->commitThumbnail($request->get('folderFile'));
            PanduanSistemFile::commitFromTemp($panduan->id, $request->get('folderLampiran'));

            return $panduan;
        });

        return $item
            ? $this->jsonSuccess('Data Panduan Sistem berhasil ditambahkan')
            : $this->jsonError('Data Panduan Sistem gagal ditambahkan');
    }

    public function edit($id)
    {
        $panduanSistem = PanduanSistem::find($id);

        if (! $panduanSistem) {
            return $this->jsonError('Data Panduan Sistem tidak ditemukan', 404);
        }

        return $this->jsonSuccess('Data Panduan Sistem ditemukan', [
            'judul' => $panduanSistem->judul,
            'deskripsi' => $panduanSistem->deskripsi,
        ]);
    }

    public function update(PanduanSistemRequest $request, $id)
    {
        $panduan = PanduanSistem::find($id);

        if (! $panduan) {
            return $this->jsonError('Data Panduan Sistem tidak ditemukan', 404);
        }

        $saved = DB::transaction(function () use ($panduan, $request) {
            $updated = $panduan->update([
                'judul' => $request->get('judul'),
                'deskripsi' => $request->get('deskripsi'),
            ]);
            $panduan->commitThumbnail($request->get('folderFile'));
            PanduanSistemFile::commitFromTemp($panduan->id, $request->get('folderLampiran'));

            return $updated;
        });

        return $saved
            ? $this->jsonSuccess('Data Panduan Sistem berhasil diupdate')
            : $this->jsonError('Data Panduan Sistem gagal diupdate');
    }

    public function destroy($id)
    {
        $panduan = PanduanSistem::find($id);

        if (! $panduan) {
            return $this->jsonError('Data Panduan Sistem tidak ditemukan', 404);
        }

        $recordId = $panduan->id;

        DB::transaction(fn () => $panduan->delete());

        $this->files->deleteDirectory(self::PATH_THUMBNAIL, $recordId);
        PanduanSistemFile::deleteAllFilesFor($recordId);

        return $this->jsonSuccess('Data Panduan Sistem berhasil dihapus');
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

    public function hapusFileMain($panduanSistemId)
    {
        $panduan = PanduanSistem::find($panduanSistemId);

        if (! $panduan) {
            return $this->jsonError('File thumbnail tidak ditemukan', 404);
        }

        $thumb = $panduan->nama_thumbnail;
        $recordId = $panduan->id;

        DB::transaction(fn () => $panduan->update([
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
        $panduan = PanduanSistem::where('nama_thumbnail', $filename)->first();

        if (! $panduan) {
            abort(404);
        }

        return $this->files->inlineImage(self::PATH_THUMBNAIL . $panduan->id, $panduan->nama_thumbnail);
    }
}
