<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\FileUploadRequest;
use App\Libraries\FileStorageLibrary;

use App\Models\ProgramKerjaData;
use App\Models\ProgramKerjaDokumen;
use App\Models\ProgramKerjaPekerjaan;

class DokumenController extends Controller
{
    public const PATH_DOKUMEN = 'private/programKerja/dokumen/';

    public function __construct(private readonly FileStorageLibrary $files) {}

    public function index($programKerjaId)
    {
        $programKerja = ProgramKerjaData::find($programKerjaId);

        if (! $programKerja) {
            abort(404);
        }

        return view('contents.programKerja.dokumen.index', [
            'programKerja' => $programKerja,
        ]);
    }

    public function uploadFilePendukung(FileUploadRequest $request)
    {
        $pekerjaanId = (int) $request->get('pekerjaan');

        if (! ProgramKerjaPekerjaan::find($pekerjaanId)) {
            return $this->jsonError('Data pekerjaan tidak ditemukan', 404);
        }

        $targetDir = self::PATH_DOKUMEN . $pekerjaanId;
        $uploaded = $this->files->uploadDirect($request->file('filePendukung'), $targetDir, null, true);

        try {
            DB::transaction(function () use ($pekerjaanId, $uploaded) {
                ProgramKerjaDokumen::create([
                    'pekerjaan_id' => $pekerjaanId,
                    'nama_dokumen' => $uploaded['filename'],
                    'type_dokumen' => $uploaded['extension'],
                    'ukuran_dokumen' => $uploaded['size'],
                ]);
            });

            return $this->jsonSuccess('Dokumen pendukung berhasil ditambahkan', ['filename' => $uploaded['filename']]);
        } catch (\Throwable $th) {
            $this->files->deletePermanent($targetDir, $uploaded['filename']);

            return $this->jsonError('Dokumen pendukung gagal ditambahkan');
        }
    }

    public function hapusFilePendukung(Request $request)
    {
        $dokumen = ProgramKerjaDokumen::find($request->get('item'));

        if (! $dokumen) {
            return $this->jsonError('Dokumen pendukung tidak ditemukan', 404);
        }

        $pekerjaanId = $dokumen->pekerjaan_id;
        $filename = $dokumen->nama_dokumen;

        DB::transaction(fn () => $dokumen->delete());

        $this->files->deletePermanent(self::PATH_DOKUMEN . $pekerjaanId, $filename);

        return $this->jsonSuccess('Dokumen pendukung berhasil dihapus');
    }

    public function show($programKerjaId, $itemModul)
    {
        $dokumen = ProgramKerjaDokumen::find($itemModul);

        if (! $dokumen) {
            abort(404);
        }

        return $this->files->download(self::PATH_DOKUMEN . $dokumen->pekerjaan_id, $dokumen->nama_dokumen);
    }
}
