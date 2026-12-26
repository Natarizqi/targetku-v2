<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Setting\LampiranFileRequest;
use App\Libraries\FileStorageLibrary;

use App\Models\PanduanSistemFile;

class PanduanSistemFileLampiranController extends Controller
{
    public function __construct(private readonly FileStorageLibrary $files) {}

    public function uploadLampiranFile(LampiranFileRequest $request)
    {
        $uploaded = $this->files->uploadTemp(
            $request->file('lampiran-file'),
            PanduanSistemFile::PATH_LAMPIRAN_TEMP,
            $request->get('folderLampiran')
        );

        return $this->jsonSuccess('Lampiran berhasil diupload', ['filename' => $uploaded['filename']]);
    }

    public function hapusLampiranFile(Request $request)
    {
        $filename = (string) $request->get('filename');
        $deleted = $this->files->deleteTemp(
            PanduanSistemFile::PATH_LAMPIRAN_TEMP,
            $filename,
            $request->get('folderLampiran')
        );

        return $deleted
            ? $this->jsonSuccess('File lampiran berhasil dihapus', ['filename' => $filename])
            : $this->jsonError('File lampiran gagal dihapus', 400, ['filename' => $filename]);
    }

    public function hapusLampiranFileMain(Request $request, $bonusId)
    {
        $fileId = $request->get('item') ?: $bonusId;
        $lampiran = PanduanSistemFile::find($fileId);

        if (! $lampiran) {
            return $this->jsonError('Lampiran tidak ditemukan', 404);
        }

        $location = $lampiran->panduan_sistem_id;
        $filename = $lampiran->nama_dokumen;

        DB::transaction(fn () => $lampiran->delete());

        $this->files->deletePermanent(PanduanSistemFile::PATH_LAMPIRAN . $location, $filename);

        return $this->jsonSuccess('Lampiran berhasil dihapus');
    }

    public function showLampiranMain($filename)
    {
        $lampiran = PanduanSistemFile::where('nama_dokumen', $filename)->first();

        if (! $lampiran) {
            abort(404);
        }

        return $this->files->download(
            PanduanSistemFile::PATH_LAMPIRAN . $lampiran->panduan_sistem_id,
            $lampiran->nama_dokumen
        );
    }
}
