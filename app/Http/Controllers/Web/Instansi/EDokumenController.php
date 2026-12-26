<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Http\Requests\Instansi\EDokumenRequest;
use App\Http\Requests\Setting\LampiranFileRequest;
use App\Models\DataInstansi;
use App\Models\EDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EDokumenController extends Controller
{
    public string $pathLampiran = 'private/e-dokumen/lampiran/';

    public string $pathLampiranTemp = 'private/e-dokumen/lampiran/temp/';

    public Helpers $helpers;

    public EDokumen $eDokumen;

    public function __construct()
    {
        $this->helpers = new Helpers;
        $this->eDokumen = new EDokumen;
    }

    public function index()
    {
        $allDocs = EDokumen::all(['id', 'instansi_id', 'ukuran_dokumen', 'nama_dokumen']);
        $totalBytes = (int) $allDocs->sum('ukuran_dokumen');

        return view('contents.instansi.eDokumen.index', [
            'instansi' => DataInstansi::withoutGlobalScope('statusAktif')->orderBy('nama_instansi')->get(),
            'summary' => [
                'totalDokumen' => $allDocs->count(),
                'berlampiran' => $allDocs->whereNotNull('nama_dokumen')->count(),
                'totalUkuran' => $totalBytes > 0 ? $this->helpers->formatBytes($totalBytes) : '0 B',
                'totalInstansi' => $allDocs->pluck('instansi_id')->filter()->unique()->count(),
            ],
        ]);
    }

    public function store(EDokumenRequest $request)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        try {
            DB::beginTransaction();

            $saveData = EDokumen::create([
                'nama' => $request->get('namaDokumen'),
                'instansi_id' => $instansiId,
            ]);

            $this->eDokumen->simpanFileLampiran($saveData->id, $request->get('folderLampiran'));

            DB::commit();

            return $this->helpers->retunJson(200, 'Data E-Dokumen berhasil ditambahkan');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data E-Dokumen gagal ditambahkan');
        }
    }

    public function edit($id)
    {
        $eDokumen = EDokumen::with('instansi')->find($id);

        if (! $eDokumen) {
            return $this->helpers->retunJson(404, 'Data E-Dokumen tidak ditemukan');
        }

        return $this->helpers->retunJson(200, 'Data E-Dokumen ditemukan', [
            'namaDokumen' => $eDokumen->nama,
            'instansiId' => $eDokumen->instansi_id,
        ]);
    }

    public function update(EDokumenRequest $request, $id)
    {
        $instansiId = Auth::user()->user_type !== 'App\Models\Admin'
            ? Auth::user()->user->instansi_id
            : $request->get('instansiId');

        $data = EDokumen::find($id);
        if (! $data) {
            return $this->helpers->retunJson(404, 'Data E-Dokumen tidak ditemukan');
        }

        try {
            DB::beginTransaction();

            $data->update([
                'nama' => $request->get('namaDokumen'),
                'instansi_id' => $instansiId,
            ]);

            $this->eDokumen->simpanFileLampiran($id, $request->get('folderLampiran'));

            DB::commit();

            return $this->helpers->retunJson(200, 'Data E-Dokumen berhasil diperbarui');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data E-Dokumen gagal diperbarui');
        }
    }

    public function destroy($id)
    {
        $eDokumen = EDokumen::find($id);
        if (! $eDokumen) {
            return $this->helpers->retunJson(400, 'Data E-Dokumen tidak ditemukan');
        }

        try {
            DB::beginTransaction();

            if ($eDokumen->nama_dokumen) {
                $hapusLampiran = $this->eDokumen->hapusLampiran($eDokumen->id, $eDokumen->nama_dokumen);
                if (($hapusLampiran['code'] ?? 200) != 200) {
                    DB::rollBack();

                    return $this->helpers->retunJson($hapusLampiran['code'], $hapusLampiran['pesan']);
                }
            }

            $eDokumen->delete();

            DB::commit();

            return $this->helpers->retunJson(200, 'Data E-Dokumen berhasil dihapus');
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Data E-Dokumen gagal dihapus');
        }
    }

    public function uploadLampiranFile(LampiranFileRequest $request)
    {
        $tempFolder = $request->get('folderLampiran');
        $originalName = $request->file('lampiran-file')->getClientOriginalName();
        $filename = Str::random(15) . '-' . $originalName;

        $request->file('lampiran-file')->storeAs($this->pathLampiranTemp . $tempFolder . '/', $filename);

        return $this->helpers->retunJson(200, 'Lampiran berhasil diunggah', ['filename' => $filename]);
    }

    public function hapusLampiranFile(Request $request)
    {
        $urlFile = $request->get('filename');
        $folderFileTemp = $request->get('folderLampiran');
        $folderLampiranTemp = $this->pathLampiranTemp . $folderFileTemp . '/' . $urlFile;

        if (! Storage::exists($folderLampiranTemp)) {
            return $this->helpers->retunJson(400, 'File lampiran tidak ditemukan');
        }

        $deleted = Storage::delete($folderLampiranTemp);
        if (count(Storage::files($this->pathLampiranTemp . $folderFileTemp)) === 0) {
            Storage::deleteDirectory($this->pathLampiranTemp . $folderFileTemp);
        }

        return $deleted
            ? $this->helpers->retunJson(200, 'File lampiran berhasil dihapus', ['filename' => $urlFile])
            : $this->helpers->retunJson(400, 'File lampiran gagal dihapus', ['filename' => $urlFile]);
    }

    public function hapusLampiranFileMain(Request $request, $filename)
    {
        $lampiran = EDokumen::where('nama_dokumen', $filename)->first();
        if (! $lampiran) {
            return $this->helpers->retunJson(400, 'Lampiran tidak ditemukan');
        }

        $hapusLampiran = $this->eDokumen->hapusLampiran($lampiran->id, $lampiran->nama_dokumen);
        if (($hapusLampiran['code'] ?? 200) != 200) {
            return $this->helpers->retunJson($hapusLampiran['code'], $hapusLampiran['pesan']);
        }

        $lampiran->update([
            'nama_dokumen' => null,
            'type_dokumen' => null,
            'ukuran_dokumen' => null,
        ]);

        return $this->helpers->retunJson(200, 'Lampiran berhasil dihapus');
    }

    public function showLampiranMain($filename)
    {
        $lampiran = EDokumen::where('nama_dokumen', $filename)->first();
        if (! $lampiran) {
            abort(404);
        }

        $path = $lampiran->lampiranDownload;
        if (! $path) {
            abort(404);
        }

        return Storage::download($path, $lampiran->nama_dokumen);
    }
}
