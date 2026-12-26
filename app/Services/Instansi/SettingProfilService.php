<?php

namespace App\Services\Instansi;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\User;

class SettingProfilService
{
    public const PATH_FOTO_SDM = 'public/manajemen/foto/';

    public const PATH_FOTO_SDM_TEMP = 'public/manajemen/foto/temp/';

    public const PATH_LOGO_INSTANSI = 'public/instansi/logo/';

    public const PATH_LOGO_INSTANSI_TEMP = 'public/instansi/logo/temp/';

    public function __construct(private readonly DataInstansiService $instansiService) {}

    public function updateForUser(User $authUser, array $data): bool
    {
        return DB::transaction(function () use ($authUser, $data) {
            if ($authUser->user_type === DataInstansi::class) {
                $instansiId = (int) $authUser->user_id;
                $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($instansiId);

                if (! $instansi) {
                    return false;
                }

                $kodeLama = $instansi->kode_instansi;
                $payload = [
                    'nama_instansi' => $data['namaInstansi'],
                    'kode_instansi' => $data['kodeInstansi'],
                    'telepon' => $data['telepon'] ?? null,
                    'email' => $data['email'],
                    'alamat' => $data['alamat'] ?? null,
                ];

                $foto = $data['foto'] ?? null;

                if (! empty($foto)) {
                    if (! Storage::exists(self::PATH_LOGO_INSTANSI . $foto) && Storage::exists(self::PATH_LOGO_INSTANSI_TEMP . $foto)) {
                        Storage::copy(self::PATH_LOGO_INSTANSI_TEMP . $foto, self::PATH_LOGO_INSTANSI . $foto);
                        Storage::delete(self::PATH_LOGO_INSTANSI_TEMP . $foto);
                    }
                    $payload['logo_instansi'] = $foto;
                } else {
                    $payload['logo_instansi'] = null;
                }

                $instansi->update($payload);
                $authUser->update([
                    'name' => $data['namaInstansi'],
                    'email' => $data['email'],
                ]);

                if ($data['kodeInstansi'] !== $kodeLama) {
                    $this->instansiService->updatePrefixManajemen($instansiId, $data['kodeInstansi']);
                }

                return true;
            }

            if ($authUser->user_type === DataManajemen::class) {
                $manajemen = DataManajemen::find($authUser->user_id);

                if (! $manajemen) {
                    return false;
                }

                $payload = [
                    'gelar_depan' => $data['gelarDepan'] ?? null,
                    'gelar_belakang' => $data['gelarBelakang'] ?? null,
                    'nama_lengkap' => $data['namaLengkap'],
                    'no_hp' => $data['noHp'] ?? null,
                    'kelamin' => $data['kelamin'],
                ];

                if (array_key_exists('jabatan', $data) && $data['jabatan'] !== null && $data['jabatan'] !== '') {
                    $payload['jabatan'] = $data['jabatan'];
                }

                $foto = $data['foto'] ?? null;

                if (! empty($foto)) {
                    if (! Storage::exists(self::PATH_FOTO_SDM . $foto) && Storage::exists(self::PATH_FOTO_SDM_TEMP . $foto)) {
                        Storage::copy(self::PATH_FOTO_SDM_TEMP . $foto, self::PATH_FOTO_SDM . $foto);
                        Storage::delete(self::PATH_FOTO_SDM_TEMP . $foto);
                    }
                    $payload['foto'] = $foto;
                } else {
                    $payload['foto'] = null;
                }

                $manajemen->update($payload);
                $authUser->update(['name' => $data['namaLengkap']]);

                return true;
            }

            // Admin / Super Admin
            $authUser->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            return true;
        });
    }
}
