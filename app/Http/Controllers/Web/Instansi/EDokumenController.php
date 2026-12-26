<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\Instansi\EDokumenRequest;
use App\Http\Requests\Setting\LampiranFileRequest;
use App\Libraries\FileStorageLibrary;

use App\Models\DataInstansi;
use App\Models\EDokumen;

class EDokumenController extends Controller
{
    public function __construct(private readonly FileStorageLibrary $files) {}

    public function index()
    {
        $allDocs = EDokumen::all(['id', 'instansi_id', 'ukuran_dokumen', 'nama_dokumen']);
        $totalBytes = (int) $allDocs->sum('ukuran_dokumen');

        return view('contents.instansi.eDokumen.index', [
            'instansi' => DataInstansi::withoutGlobalScope('statusAktif')->select(['id', 'nama_instansi'])->orderBy('nama_instansi')->get(),
            'summary' => [
                'totalDokumen' => $allDocs->count(),
                'berlampiran' => $allDocs->whereNotNull('nama_dokumen')->count(),
                'totalUkuran' => $totalBytes > 0 ? $this->helpers()->formatBytes($totalBytes) : '0 B',
                'totalInstansi' => $allDocs->pluck('instansi_id')->filter()->unique()->count(),
            ],
        ]);
    }

    public function store(EDokumenRequest $request)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        DB::transaction(function () use ($request, $instansiId) {
            $dokumen = EDokumen::create([
                'nama' => $request->get('namaDokumen'),
                'instansi_id' => $instansiId,
            ]);
            $dokumen->commitLampiran($request->get('folderLampiran'));
        });

        return $this->jsonSuccess('Data E-Dokumen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $eDokumen = EDokumen::with('instansi')->find($id);

        if (! $eDokumen) {
            return $this->jsonError('Data E-Dokumen tidak ditemukan', 404);
        }

        return $this->jsonSuccess('Data E-Dokumen ditemukan', [
            'namaDokumen' => $eDokumen->nama,
            'instansiId' => $eDokumen->instansi_id,
        ]);
    }

    public function update(EDokumenRequest $request, $id)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $dokumen = EDokumen::find($id);

        if (! $dokumen) {
            return $this->jsonError('Data E-Dokumen tidak ditemukan', 404);
        }

        DB::transaction(function () use ($dokumen, $request, $instansiId) {
            $dokumen->update([
                'nama' => $request->get('namaDokumen'),
                'instansi_id' => $instansiId,
            ]);
            $dokumen->commitLampiran($request->get('folderLampiran'));
        });

        return $this->jsonSuccess('Data E-Dokumen berhasil diperbarui');
    }

    public function destroy($id)
    {
        $dokumen = EDokumen::find($id);

        if (! $dokumen) {
            return $this->jsonError('Data E-Dokumen tidak ditemukan', 404);
        }

        $docId = $dokumen->id;

        DB::transaction(fn () => $dokumen->delete());

        $this->files->deleteDirectory(EDokumen::PATH_LAMPIRAN, $docId);

        return $this->jsonSuccess('Data E-Dokumen berhasil dihapus');
    }

    public function uploadLampiranFile(LampiranFileRequest $request)
    {
        $uploaded = $this->files->uploadTemp(
            $request->file('lampiran-file'),
            EDokumen::PATH_LAMPIRAN_TEMP,
            $request->get('folderLampiran')
        );

        return $this->jsonSuccess('Lampiran berhasil diunggah', ['filename' => $uploaded['filename']]);
    }

    public function hapusLampiranFile(Request $request)
    {
        $filename = (string) $request->get('filename');
        $deleted = $this->files->deleteTemp(
            EDokumen::PATH_LAMPIRAN_TEMP,
            $filename,
            $request->get('folderLampiran')
        );

        return $deleted
            ? $this->jsonSuccess('File lampiran berhasil dihapus', ['filename' => $filename])
            : $this->jsonError('File lampiran gagal dihapus', 400, ['filename' => $filename]);
    }

    public function hapusLampiranFileMain(Request $request, $filename)
    {
        $lampiran = EDokumen::where('nama_dokumen', $filename)->first();

        if (! $lampiran) {
            return $this->jsonError('Lampiran tidak ditemukan', 404);
        }

        $docId = $lampiran->id;
        $docName = $lampiran->nama_dokumen;

        DB::transaction(fn () => $lampiran->update([
            'nama_dokumen' => null,
            'type_dokumen' => null,
            'ukuran_dokumen' => null,
        ]));

        $this->files->deletePermanent(EDokumen::PATH_LAMPIRAN . $docId, $docName);

        return $this->jsonSuccess('Lampiran berhasil dihapus');
    }

    public function showLampiranMain($filename)
    {
        $lampiran = EDokumen::where('nama_dokumen', $filename)->first();

        if (! $lampiran) {
            abort(404);
        }

        return $this->files->download(EDokumen::PATH_LAMPIRAN . $lampiran->id, $lampiran->nama_dokumen);
    }
}
