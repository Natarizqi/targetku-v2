<?php

namespace App\Http\Controllers\Web\ProgramKerja;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

use App\Http\Requests\ProgramKerja\FileUploadRequest;

use App\Helpers\Helpers;

use App\Models\ProgramKerjaDokumen;
use App\Models\ProgramKerjaData;

class DokumenController extends Controller
{
    public $pathDokumenPendukung = 'private/programKerja/dokumen/';
    public $pathDokumenPendukungTemp = 'private/programKerja/dokumen/temp/';

    public $helpers;

    /**
     * Constructor.
     *
     * @return void
     */
    public function __construct()
    {
        $this->helpers = new Helpers;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($programKerjaId)
    {
        $data['programKerja'] = ProgramKerjaData::where('id', $programKerjaId)->first();

        return view('contents.programKerja.dokumen.index', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function uploadFilePendukung(FileUploadRequest $request)
    {
        $originalName = $request->file('filePendukung')->getClientOriginalName();
        $extension = $request->file('filePendukung')->getClientOriginalExtension();
        $size = $request->file('filePendukung')->getSize();

        $location = $request->get('pekerjaan');

        // Check File di Storage
        if (Storage::exists($this->pathDokumenPendukung . $location . '/' . $originalName)) {
            $filename = Str::random(5) . '-' . $originalName;
        } else {
            $filename = $originalName;
        }

        // Check file di DB
        // $dokumenPendukungCount = ProgramKerjaDokumen::where('kurikulum_login_diklat_id', $request->get('kurikulum'))->count();

        // if ($dokumenPendukungCount >= 5) {
        //     return $this->helpers->retunJson(400, 'Maximal file yang bisa diupload adalah 5 file');
        // }

        try {
            DB::beginTransaction();

            // Simpan di Storage
            $path = $request->file('filePendukung')->storeAs($this->pathDokumenPendukung . $location, $filename);

            // Simpan Database
            $saveData = ProgramKerjaDokumen::create([
                'pekerjaan_id' => $request->get('pekerjaan'),
                'nama_dokumen' => $filename,
                'type_dokumen' => $extension,
                'ukuran_dokumen' => $size
            ]);

            DB::commit();

            if ($saveData) {
                return $this->helpers->retunJson(200, 'Dokumen Pendukung berhasil ditambahkan', ['filename' => $filename]);
            } else {
                Storage::delete($this->pathDokumenPendukung . $location . '/' . $filename);

                return $this->helpers->retunJson(400, 'Dokumen Pendukung gagal ditambahkan');
            }
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Dokumen Pendukung gagal ditambahkan');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function hapusFilePendukung(Request $request)
    {
        $itemModul = $request->get('item');

        // Cek DB
        $dokumenPendukung = ProgramKerjaDokumen::where('id', $itemModul)->with('pekerjaan')->first();

        if ($dokumenPendukung == null) {
            return $this->helpers->retunJson(400, 'File Pendukung gagal dihapus');
        }

        // Cek Jika User Boleh menghapus Kurikulum
        // $cekIsiPermission = $this->instansiPeserta->checkUserPermissionInstansiPeserta($dokumenPendukung->kurikulumLoginDiklat->instansi_peserta_id);

        // if ($cekIsiPermission == false) {
        //     return $this->helpers->retunJson(400, 'File Pendukung gagal dihapus');
        // }

        $location = $dokumenPendukung->pekerjaan_id;
        $filename = $dokumenPendukung->nama_dokumen;

        $dokumenPendukungPath = $this->pathDokumenPendukung . $location . '/' . $filename;

        if (!(Storage::exists($dokumenPendukungPath))) {
            return $this->helpers->retunJson(400, 'Dokumen Pendukung gagal dihapus');
        }

        try {
            DB::beginTransaction();

            $dokumenPendukung->destroy($itemModul);
            $hapusDokumenPendukung = Storage::delete($dokumenPendukungPath);

            DB::commit();

            $hapusDokumenPendukung ?
                $response = $this->helpers->retunJson(200, 'Dokumen Pendukung berhasil dihapus') :
                $response = $this->helpers->retunJson(400, 'Dokumen Pendukung gagal dihapus');

            return $response;
        } catch (\Throwable $th) {
            DB::rollBack();

            return $this->helpers->retunJson(400, 'Dokumen Pendukung gagal dihapus');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($programKerjaId, $itemModul)
    {
        // Cek DB
        $dokumenPendukung = ProgramKerjaDokumen::where('id', $itemModul)->with('pekerjaan')->first();

        if ($dokumenPendukung == null) {
            return abort(404);
        }

        // if (Auth::user()->user_type == 'App\Models\MasterPeserta') {
        //     $userLogin = Auth::user()->user;

        //     if ($userLogin->instansi_id != $dokumenPendukung->kurikulumLoginDiklat->instansi_peserta_id) {
        //         return abort(404);
        //     }
        // }

        // if (Auth::user()->user_type != 'App\Models\MasterPeserta') {
        //     // Cek Jika User Boleh melihat Kurikulum
        //     $cekIsiPermission = $this->instansiPeserta->checkUserPermissionInstansiPeserta($dokumenPendukung->kurikulumLoginDiklat->instansi_peserta_id);

        //     if ($cekIsiPermission == false) {
        //         return abort(404);
        //     }
        // }

        $path = $dokumenPendukung->dokumenPendukungDownload;

        if ($path) {
            return Storage::download($path);
        } else {
            abort(404);
        }
    }
}
