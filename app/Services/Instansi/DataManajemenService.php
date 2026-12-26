<?php

namespace App\Services\Instansi;

use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\MasterSubscribeManajemen;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataManajemenService
{
    public const MAX_QUOTA_PER_INSTANSI = 50;

    public function getSummary(?int $instansiId = null): array
    {
        $now = Carbon::today();

        $query = DataManajemen::checkInstansiManual()
            ->when($instansiId, fn ($q) => $q->where('instansi_id', $instansiId));

        $rows = $query->get(['id', 'status', 'expired_date', 'instansi_id']);

        $total = $rows->count();
        $aktif = $rows->where('status', 'Y')->count();
        $nonaktif = $total - $aktif;
        $subscribeAktif = $rows->filter(fn ($m) => $m->expired_date && Carbon::parse($m->expired_date)->gte($now))->count();

        return [
            'total' => $total,
            'aktif' => $aktif,
            'nonaktif' => $nonaktif,
            'subscribeAktif' => $subscribeAktif,
            'kuotaMax' => self::MAX_QUOTA_PER_INSTANSI,
            'isSingleInstansi' => $instansiId !== null,
        ];
    }

    public function createNoRegistrasi(int $instansiId): string
    {
        $dataInstansi = DataInstansi::withoutGlobalScope('statusAktif')->find($instansiId);
        $kodeManajemen = $dataInstansi?->kode_instansi ?: ('JYI' . $instansiId . '-');
        $lastData = DataManajemen::where('instansi_id', $instansiId)->orderByDesc('id')->first();

        if (! $lastData) {
            return $kodeManajemen . '000001';
        }

        $digits = preg_replace('/\D/', '', substr((string) $lastData->noreg, -6));
        $nextNumber = ((int) $digits) + 1;

        return $kodeManajemen . str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public function create(array $data, int $instansiId): array
    {
        $jumlahPeserta = DataManajemen::where('instansi_id', $instansiId)->count();
        if ($jumlahPeserta >= self::MAX_QUOTA_PER_INSTANSI) {
            return ['ok' => false, 'message' => 'Kuota instansi sudah mencapai batas maksimal ' . self::MAX_QUOTA_PER_INSTANSI . ' SDM'];
        }

        $noreg = $this->createNoRegistrasi($instansiId);

        return DB::transaction(function () use ($data, $instansiId, $noreg) {
            $manajemen = DataManajemen::create([
                'noreg' => $noreg,
                'nama_lengkap' => $data['namaLengkap'],
                'gelar_depan' => $data['gelarDepan'] ?? null,
                'gelar_belakang' => $data['gelarBelakang'] ?? null,
                'kelamin' => $data['kelamin'],
                'jabatan' => $data['jabatan'],
                'unit_kerja_id' => $data['unitKerja'],
                'status' => $data['status'],
                'instansi_id' => $instansiId,
                'no_hp' => $data['noHp'] ?? null,
            ]);

            $user = $manajemen->user()->create([
                'username' => $noreg,
                'name' => $data['namaLengkap'],
                'email' => $data['email'],
                'password' => Hash::make('12345678'),
                'is_aktif' => $data['status'] === 'Y' ? 'aktif' : 'tidak',
            ]);

            $user->roles()->sync(['3']);

            return ['ok' => true, 'data' => $manajemen, 'message' => 'Data Manajemen SDM berhasil ditambahkan'];
        });
    }

    public function update(int $id, array $data, int $instansiId): array
    {
        $existing = DataManajemen::find($id);
        if (! $existing) {
            return ['ok' => false, 'message' => 'Data Manajemen SDM tidak ditemukan'];
        }

        if ((int) $existing->instansi_id !== $instansiId) {
            $jumlahPeserta = DataManajemen::where('instansi_id', $instansiId)->count();
            if ($jumlahPeserta >= self::MAX_QUOTA_PER_INSTANSI) {
                return ['ok' => false, 'message' => 'Instansi tujuan sudah mencapai batas maksimal ' . self::MAX_QUOTA_PER_INSTANSI . ' SDM'];
            }
        }

        return DB::transaction(function () use ($existing, $id, $data, $instansiId) {
            $existing->update([
                'nama_lengkap' => $data['namaLengkap'],
                'gelar_depan' => $data['gelarDepan'] ?? null,
                'gelar_belakang' => $data['gelarBelakang'] ?? null,
                'kelamin' => $data['kelamin'],
                'jabatan' => $data['jabatan'],
                'unit_kerja_id' => $data['unitKerja'],
                'status' => $data['status'],
                'instansi_id' => $instansiId,
                'no_hp' => $data['noHp'] ?? null,
            ]);

            $user = User::where('user_id', $id)->where('user_type', DataManajemen::class)->first();
            if ($user) {
                $user->update([
                    'name' => $data['namaLengkap'],
                    'email' => $data['email'],
                    'is_aktif' => $data['status'] === 'Y' ? 'aktif' : 'tidak',
                ]);
            } else {
                $user = $existing->user()->create([
                    'username' => $existing->noreg ?: ('sdm_' . $existing->id),
                    'name' => $data['namaLengkap'],
                    'email' => $data['email'],
                    'password' => Hash::make('12345678'),
                    'is_aktif' => $data['status'] === 'Y' ? 'aktif' : 'tidak',
                ]);
            }
            $user->roles()->sync(['3']);

            return ['ok' => true, 'data' => $existing->fresh(), 'message' => 'Data Manajemen SDM berhasil diperbarui'];
        });
    }

    public function destroy(int $id): bool
    {
        $manajemen = DataManajemen::find($id);
        if (! $manajemen) {
            return false;
        }

        return DB::transaction(function () use ($manajemen, $id) {
            $user = User::where('user_id', $id)->where('user_type', DataManajemen::class)->first();
            if ($user) {
                $user->roles()->detach();
                $user->delete();
            }

            $manajemen->delete();

            return true;
        });
    }

    public function resetAkun(int $id): ?DataManajemen
    {
        $manajemen = DataManajemen::find($id);
        if (! $manajemen) {
            return null;
        }

        User::where('user_id', $id)
            ->where('user_type', DataManajemen::class)
            ->update([
                'username' => $manajemen->noreg,
                'name' => $manajemen->nama_lengkap,
                'password' => Hash::make('12345678'),
                'is_aktif' => 'aktif',
            ]);

        return $manajemen;
    }

    public function updateSubscribe(int $id, int $paketId): bool
    {
        $paket = MasterSubscribeManajemen::find($paketId);
        $lamaHari = (int) ($paket->lama_masa_subscribe ?? 30);
        $expiredDate = Carbon::now()->addDays($lamaHari);

        return DB::transaction(function () use ($id, $paketId, $expiredDate) {
            $updated = DataManajemen::where('id', $id)->update([
                'status' => 'Y',
                'expired_date' => $expiredDate,
                'subscribe_id' => $paketId,
            ]);

            User::where('user_id', $id)
                ->where('user_type', DataManajemen::class)
                ->update(['is_aktif' => 'aktif']);

            return $updated > 0;
        });
    }
}
