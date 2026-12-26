<?php

namespace App\Http\Controllers\Web\Instansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

use App\Helpers\Helpers;
use App\Http\Requests\Instansi\SettingProfilRequest;
use App\Services\Instansi\SettingProfilService;

use App\Models\DataInstansi;
use App\Models\DataManajemen;

class SettingProfilController extends Controller
{
    public Helpers $helpers;

    public function __construct(private readonly SettingProfilService $service)
    {
        $this->helpers = Helpers::instance();
    }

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
                ? $this->helpers->retunJson(200, 'Profil berhasil diperbarui')
                : $this->helpers->retunJson(400, 'Profil gagal diperbarui');
        } catch (\Throwable $th) {
            return $this->helpers->retunJson(400, 'Terjadi kesalahan saat memperbarui profil');
        }
    }

    public function upload(Request $request)
    {
        if (! $request->hasFile('file')) {
            return $this->helpers->retunJson(422, 'File gambar tidak ditemukan');
        }

        $originalName = $request->file('file')->getClientOriginalName();
        $filename = Str::random(15) . '-' . $originalName;

        if (Auth::user()->user_type === DataInstansi::class) {
            $request->file('file')->storeAs(SettingProfilService::PATH_LOGO_INSTANSI_TEMP, $filename);
        } elseif (Auth::user()->user_type === DataManajemen::class) {
            $request->file('file')->storeAs(SettingProfilService::PATH_FOTO_SDM_TEMP, $filename);
        }

        return $this->helpers->retunJson(200, 'Foto profil berhasil diunggah', ['filename' => $filename]);
    }

    public function delete(Request $request)
    {
        $foto = (string) $request->get('foto', '');

        if ($foto === '') {
            return $this->helpers->retunJson(200, 'Foto profil dihapus');
        }

        $paths = Auth::user()->user_type === DataInstansi::class
            ? [SettingProfilService::PATH_LOGO_INSTANSI . $foto, SettingProfilService::PATH_LOGO_INSTANSI_TEMP . $foto]
            : [SettingProfilService::PATH_FOTO_SDM . $foto, SettingProfilService::PATH_FOTO_SDM_TEMP . $foto];

        foreach ($paths as $path) {
            if (Storage::exists($path)) {
                Storage::delete($path);
            }
        }

        return $this->helpers->retunJson(200, 'Foto profil berhasil dihapus');
    }
}
