<?php

namespace App\Http\Controllers\Web\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Libraries\FileStorageLibrary;

use App\Models\SistemParameter;

class PengaturanTampilanController extends Controller
{
    private const PATH_SETTING = 'public/setting/tampilan/';

    private const ALLOWED_PARAMS = [
        'logo_sidebar',
        'logo_menu_manajemen',
        'logo_login_page',
        'logo_aplikasi',
        'favicon',
    ];

    public function __construct(private readonly FileStorageLibrary $files) {}

    public function index()
    {
        $tampilan = SistemParameter::where('kategori_parameter', 'tampilan')->get();
        $dataTampilan = [];

        foreach ($tampilan as $tampil) {
            $dataTampilan[$tampil->nama_parameter] = [
                'isi' => $tampil->isi,
                'base64_image' => $this->files->toBase64(self::PATH_SETTING, $tampil->isi),
            ];
        }

        return view('contents.setting.pengaturanTampilan.index', [
            'tampilan' => $dataTampilan,
        ]);
    }

    public function upload(Request $request, $parameter)
    {
        if (! in_array($parameter, self::ALLOWED_PARAMS, true)) {
            return $this->jsonError('Parameter tampilan tidak valid', 404);
        }

        $request->validate([
            $parameter => 'required|image|mimes:png,jpg,jpeg,webp,ico,svg|max:2048',
        ], [
            $parameter . '.required' => 'Pilih file gambar terlebih dahulu.',
            $parameter . '.image' => 'File harus berupa gambar yang valid.',
            $parameter . '.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $uploaded = $this->files->uploadDirect($request->file($parameter), self::PATH_SETTING);
        $filename = $uploaded['filename'];

        $oldFile = DB::transaction(function () use ($parameter, $filename) {
            $sistemParameter = SistemParameter::firstOrCreate(
                ['nama_parameter' => $parameter],
                ['kategori_parameter' => 'tampilan', 'isi' => '']
            );
            $previous = $sistemParameter->isi;
            $sistemParameter->update(['isi' => $filename]);

            return $previous;
        });

        if ($oldFile && $oldFile !== $filename) {
            $this->files->deletePermanent(self::PATH_SETTING, $oldFile);
        }

        return $this->jsonSuccess('Logo / Gambar berhasil diupload', [
            'filename' => $filename,
            'base64_image' => $this->files->toBase64(self::PATH_SETTING, $filename),
        ]);
    }

    public function delete($parameter)
    {
        $sistemParameter = SistemParameter::where('nama_parameter', $parameter)->first();

        if (! $sistemParameter) {
            return $this->jsonError('Parameter tampilan tidak ditemukan', 404);
        }

        $oldFile = $sistemParameter->isi;

        DB::transaction(fn () => $sistemParameter->update(['isi' => '']));

        $this->files->deletePermanent(self::PATH_SETTING, $oldFile);

        return $this->jsonSuccess('Gambar berhasil dihapus');
    }
}
