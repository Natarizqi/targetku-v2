<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Requests\Instansi\SettingProfilRequest;
use App\Libraries\FileStorageLibrary;
use App\Services\Instansi\SettingProfilService;

use App\Models\DataInstansi;
use App\Models\DataManajemen;

class SettingProfilController extends Controller
{
    public function __construct(
        private readonly SettingProfilService $service,
        private readonly FileStorageLibrary $files
    ) {}

    public function index()
    {
        $authUser = Auth::user();
        $authUser->loadMissing('user', 'roles');

        if ($authUser->user_type === DataManajemen::class && $authUser->user) {
            $authUser->user->loadMissing(['instansiManajemen', 'jabatanPegawai', 'unitKerja']);
        }

        return view('contents.instansi.settingProfil.index', [
            'authUser' => $authUser,
            'profile' => $authUser->user,
            'userType' => $authUser->user_type,
        ]);
    }

    public function update(SettingProfilRequest $request)
    {
        try {
            $payload = $request->validated();
            $payload['foto'] = $request->get('foto');

            $ok = $this->service->updateForUser(Auth::user(), $payload);

            return $ok
                ? $this->jsonSuccess('Profil berhasil diperbarui')
                : $this->jsonError('Profil gagal diperbarui');
        } catch (\Throwable $th) {
            return $this->jsonError('Terjadi kesalahan saat memperbarui profil');
        }
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'file.required' => 'Pilih file gambar terlebih dahulu.',
            'file.image' => 'File harus berupa gambar yang valid.',
            'file.mimes' => 'Format gambar harus PNG, JPG, JPEG, atau WEBP.',
            'file.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $tempDir = Auth::user()->user_type === DataInstansi::class
            ? SettingProfilService::PATH_LOGO_INSTANSI_TEMP
            : SettingProfilService::PATH_FOTO_SDM_TEMP;

        $uploaded = $this->files->uploadTemp($request->file('file'), $tempDir);

        return $this->jsonSuccess('Foto profil berhasil diunggah', ['filename' => $uploaded['filename']]);
    }

    public function delete(Request $request)
    {
        $foto = (string) $request->get('foto', '');

        if ($foto !== '') {
            if (Auth::user()->user_type === DataInstansi::class) {
                $this->files->deletePermanent(SettingProfilService::PATH_LOGO_INSTANSI, $foto);
                $this->files->deleteTemp(SettingProfilService::PATH_LOGO_INSTANSI_TEMP, $foto);
            } else {
                $this->files->deletePermanent(SettingProfilService::PATH_FOTO_SDM, $foto);
                $this->files->deleteTemp(SettingProfilService::PATH_FOTO_SDM_TEMP, $foto);
            }
        }

        return $this->jsonSuccess('Foto profil berhasil dihapus');
    }
}
