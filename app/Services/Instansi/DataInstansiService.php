<?php

namespace App\Services\Instansi;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\DataInstansi;
use App\Models\DataInstansiSubscribeLog;
use App\Models\DataManajemen;
use App\Models\MasterPrioritasPekerjaan;
use App\Models\MasterSubscribe;
use App\Models\Role;
use App\Models\User;

use Carbon\Carbon;

class DataInstansiService
{
    public function getSummary(): array
    {
        $now = Carbon::today();
        $soonThreshold = Carbon::today()->addDays(30);

        $all = DataInstansi::withoutGlobalScope('statusAktif')
            ->withCount('manajemen')
            ->get(['id', 'status', 'status_reg', 'expired_date']);

        $total = $all->count();
        $aktif = $all->where('status', 'Y')->count();
        $nonaktif = $total - $aktif;
        $menungguVerifikasi = $all->where('status_reg', 'Menunggu')->count();
        $subscribeAktif = $all->filter(fn ($i) => $i->expired_date && Carbon::parse($i->expired_date)->gte($now))->count();
        $segeraHabis = $all->filter(fn ($i) => $i->expired_date && Carbon::parse($i->expired_date)->between($now, $soonThreshold))->count();
        $totalSdm = (int) $all->sum('manajemen_count');

        return [
            'total' => $total,
            'aktif' => $aktif,
            'nonaktif' => $nonaktif,
            'menungguVerifikasi' => $menungguVerifikasi,
            'subscribeAktif' => $subscribeAktif,
            'segeraHabis' => $segeraHabis,
            'totalSdm' => $totalSdm,
        ];
    }

    public function registerPublic(array $data): DataInstansi
    {
        return DB::transaction(function () use ($data) {
            $instansi = DataInstansi::create([
                'nama_instansi' => $data['nama_instansi'],
                'telepon' => $data['telepon'] ?? null,
                'surat_pernyataan' => $data['filename'] ?? null,
                'email' => $data['email'],
                'status' => 'N',
                'alamat' => '',
                'status_reg' => 'Menunggu',
            ]);

            $user = $instansi->user()->create([
                'username' => $data['username_regis'],
                'name' => $data['nama_instansi'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_aktif' => 'tidak',
            ]);

            $this->assignAdminInstansiRole($user);

            return $instansi;
        });
    }

    public function create(array $data): DataInstansi
    {
        return DB::transaction(function () use ($data) {
            $instansi = DataInstansi::create([
                'nama_instansi' => $data['namaInstansi'],
                'alamat' => $data['alamat'] ?? null,
                'kode_instansi' => $data['kodeInstansi'],
                'telepon' => $data['telepon'] ?? null,
                'email' => $data['email'],
                'status' => $data['status'],
                'status_reg' => $data['statusReg'],
            ]);

            $loginNoReg = ! empty($data['kodeInstansi'])
                ? (string) $data['kodeInstansi']
                : (string) ($data['username'] ?? ('INS-' . $instansi->id));

            $user = $instansi->user()->create([
                'username' => $loginNoReg,
                'name' => $data['namaInstansi'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_aktif' => $data['status'] === 'Y' ? 'aktif' : 'tidak',
            ]);

            $this->assignAdminInstansiRole($user);

            MasterPrioritasPekerjaan::insert([
                ['instansi_id' => $instansi->id, 'nama' => 'Rendah'],
                ['instansi_id' => $instansi->id, 'nama' => 'Medium'],
                ['instansi_id' => $instansi->id, 'nama' => 'Tinggi'],
            ]);

            return $instansi;
        });
    }

    public function update(int $id, array $data): bool
    {
        return DB::transaction(function () use ($id, $data) {
            $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

            if (! $instansi) {
                return false;
            }

            $kodeLama = $instansi->kode_instansi;
            $kodeBaru = $data['kodeInstansi'] ?? $kodeLama;

            $instansi->update([
                'nama_instansi' => $data['namaInstansi'],
                'alamat' => $data['alamat'] ?? null,
                'kode_instansi' => $kodeBaru,
                'telepon' => $data['telepon'] ?? null,
                'email' => $data['email'],
                'status' => $data['status'],
            ]);

            if ($kodeBaru && $kodeBaru !== $kodeLama) {
                $this->updatePrefixManajemen($id, $kodeBaru);
            }

            $user = User::where('user_id', $id)->where('user_type', DataInstansi::class)->first();

            if (! $user) {
                $username = $kodeBaru ?: ('INS-' . $id);

                if (User::where('username', $username)->exists()) {
                    $username .= '-' . Str::lower(Str::random(4));
                }

                $user = $instansi->user()->create([
                    'username' => $username,
                    'name' => $data['namaInstansi'],
                    'email' => $data['email'],
                    'password' => Hash::make('Password#123'),
                    'is_aktif' => $data['status'] === 'Y' ? 'aktif' : 'tidak',
                ]);
            } else {
                $userPayload = [
                    'name' => $data['namaInstansi'],
                    'email' => $data['email'],
                    'is_aktif' => $data['status'] === 'Y' ? 'aktif' : 'tidak',
                ];

                if ($kodeBaru && $kodeBaru !== $kodeLama && ! User::where('username', $kodeBaru)->where('id', '!=', $user->id)->exists()) {
                    $userPayload['username'] = $kodeBaru;
                }

                $user->update($userPayload);
            }

            $this->assignAdminInstansiRole($user);

            return true;
        });
    }

    public function updateSubscribe(int $id, int $paketId, string $mode = 'extend', ?string $catatan = null): ?Carbon
    {
        $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

        if (! $instansi) {
            return null;
        }

        $paket = MasterSubscribe::find($paketId);
        $lamaHari = (int) ($paket->lama_masa_subscribe ?? 30);
        $expiredSebelum = $instansi->expired_date ? Carbon::parse($instansi->expired_date) : null;

        $today = Carbon::today();
        $baseDate = $today;

        if ($mode === 'extend' && $expiredSebelum && $expiredSebelum->gt($today)) {
            $baseDate = $expiredSebelum;
        }

        $expiredDate = $baseDate->copy()->addDays($lamaHari);
        $logMode = $expiredSebelum === null ? 'aktivasi' : ($mode === 'reset' ? 'reset' : 'extend');

        DB::transaction(function () use ($id, $paketId, $paket, $lamaHari, $logMode, $expiredSebelum, $expiredDate, $catatan) {
            DataInstansi::withoutGlobalScope('statusAktif')
                ->where('id', $id)
                ->update([
                    'status' => 'Y',
                    'status_reg' => 'Setuju',
                    'expired_date' => $expiredDate,
                    'subscribe_id' => $paketId,
                ]);

            User::where('user_id', $id)
                ->where('user_type', DataInstansi::class)
                ->update(['is_aktif' => 'aktif']);

            DataInstansiSubscribeLog::create([
                'instansi_id' => $id,
                'subscribe_id' => $paket?->id ?? $paketId,
                'nama_paket' => $paket?->nama_paket ?? 'Paket Subscribe',
                'lama_hari' => $lamaHari,
                'mode' => $logMode,
                'expired_sebelum' => $expiredSebelum?->toDateString(),
                'expired_sesudah' => $expiredDate->toDateString(),
                'catatan' => $catatan ?: null,
                'created_by' => Auth::id(),
            ]);
        });

        return $expiredDate;
    }

    public function getSubscribeLogs(int $instansiId, int $limit = 15): array
    {
        return DataInstansiSubscribeLog::with('creator')
            ->where('instansi_id', $instansiId)
            ->latest('id')
            ->limit($limit)
            ->get()
            ->map(fn (DataInstansiSubscribeLog $log) => [
                'id' => $log->id,
                'nama_paket' => $log->nama_paket,
                'lama_hari' => $log->lama_hari,
                'mode' => $log->mode,
                'mode_label' => $log->mode_label,
                'mode_badge' => $log->mode_badge,
                'expired_sebelum' => $log->expired_sebelum ? $log->expired_sebelum->translatedFormat('d M Y') : null,
                'expired_sesudah' => $log->expired_sesudah ? $log->expired_sesudah->translatedFormat('d M Y') : '-',
                'catatan' => $log->catatan,
                'creator_name' => $log->creator?->name ?? 'Sistem',
                'created_at' => $log->created_at ? $log->created_at->translatedFormat('d M Y, H:i') : '-',
            ])
            ->all();
    }

    public function updateStatusRegistrasi(int $id, string $statusReg, ?int $paketId = null, ?string $kodeInstansi = null): bool
    {
        $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

        if (! $instansi) {
            return false;
        }

        $paket = $paketId ? MasterSubscribe::find($paketId) : MasterSubscribe::orderBy('id')->first();
        $lamaHari = (int) ($paket->lama_masa_subscribe ?? 30);
        $expiredSebelum = $instansi->expired_date ? Carbon::parse($instansi->expired_date) : null;
        $expiredDate = Carbon::today()->addDays($lamaHari);
        $isApproved = $statusReg === 'Setuju';

        $finalKode = $kodeInstansi ?: $instansi->kode_instansi;

        if ($isApproved && empty($finalKode)) {
            $slug = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', (string) $instansi->nama_instansi), 0, 4) ?: 'INS');
            $finalKode = $slug . '-' . str_pad((string) $id, 2, '0', STR_PAD_LEFT) . '-';
        }

        return DB::transaction(function () use ($id, $statusReg, $isApproved, $paket, $lamaHari, $expiredSebelum, $expiredDate, $finalKode) {
            $payload = [
                'status_reg' => $statusReg,
                'status' => $isApproved ? 'Y' : 'N',
            ];

            if ($isApproved) {
                $payload['kode_instansi'] = $finalKode;
                $payload['subscribe_id'] = $paket?->id;
                $payload['expired_date'] = $expiredDate;
            } else {
                $payload['subscribe_id'] = null;
                $payload['expired_date'] = null;
            }

            DataInstansi::withoutGlobalScope('statusAktif')
                ->where('id', $id)
                ->update($payload);

            $instansiUser = User::where('user_id', $id)
                ->where('user_type', DataInstansi::class)
                ->first();

            if ($instansiUser) {
                $userUpdate = ['is_aktif' => $isApproved ? 'aktif' : 'tidak'];

                if ($isApproved && ! empty($finalKode) && ! User::where('username', $finalKode)->where('id', '!=', $instansiUser->id)->exists()) {
                    $userUpdate['username'] = $finalKode;
                }

                $instansiUser->update($userUpdate);
            }

            if ($isApproved) {
                if (! MasterPrioritasPekerjaan::where('instansi_id', $id)->exists()) {
                    MasterPrioritasPekerjaan::insert([
                        ['instansi_id' => $id, 'nama' => 'Rendah'],
                        ['instansi_id' => $id, 'nama' => 'Medium'],
                        ['instansi_id' => $id, 'nama' => 'Tinggi'],
                    ]);
                }

                DataInstansiSubscribeLog::create([
                    'instansi_id' => $id,
                    'subscribe_id' => $paket?->id,
                    'nama_paket' => $paket?->nama_paket ?? 'Paket Subscribe Awal',
                    'lama_hari' => $lamaHari,
                    'mode' => 'aktivasi',
                    'expired_sebelum' => $expiredSebelum?->toDateString(),
                    'expired_sesudah' => $expiredDate->toDateString(),
                    'catatan' => 'Aktivasi paket awal saat verifikasi registrasi disetujui',
                    'created_by' => Auth::id(),
                ]);
            }

            return true;
        });
    }

    public function updateAkunUser(int $id, string $username, ?string $password = null): bool
    {
        $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

        if (! $instansi) {
            return false;
        }

        return DB::transaction(function () use ($instansi, $id, $username, $password) {
            $user = User::where('user_id', $id)->where('user_type', DataInstansi::class)->first();

            if (! $user) {
                $user = $instansi->user()->create([
                    'username' => $username,
                    'name' => $instansi->nama_instansi,
                    'email' => $instansi->email,
                    'password' => Hash::make($password ?: Str::random(16)),
                    'is_aktif' => $instansi->status === 'Y' ? 'aktif' : 'tidak',
                ]);
            } else {
                $payload = ['username' => $username];

                if (! empty($password)) {
                    $payload['password'] = Hash::make($password);
                }

                $user->update($payload);
            }

            $this->assignAdminInstansiRole($user);

            return true;
        });
    }

    private function assignAdminInstansiRole(User $user): void
    {
        $roleId = Role::where('name', 'Admin Instansi')->value('id');

        if ($roleId) {
            $user->roles()->sync([$roleId]);
        }
    }

    public function destroy(int $id): bool
    {
        $instansi = DataInstansi::withoutGlobalScope('statusAktif')->find($id);

        if (! $instansi) {
            return false;
        }

        return DB::transaction(function () use ($instansi, $id) {
            $user = User::where('user_id', $id)->where('user_type', DataInstansi::class)->first();

            if ($user) {
                $user->roles()->detach();
                $user->delete();
            }

            $instansi->delete();

            return true;
        });
    }

    public function updatePrefixManajemen(int $id, ?string $prefix = null): void
    {
        $instansi = DataInstansi::withoutGlobalScope('statusAktif')->with('manajemen')->find($id);

        if (! $instansi) {
            return;
        }

        $kode = $prefix ?: $instansi->kode_instansi;

        if (empty($kode)) {
            return;
        }

        foreach ($instansi->manajemen as $manajemen) {
            $nomor = substr((string) $manajemen->noreg, -6);
            $noRegBaru = $kode . $nomor;

            DataManajemen::where('id', $manajemen->id)->update(['noreg' => $noRegBaru]);
            User::where('user_id', $manajemen->id)
                ->where('user_type', DataManajemen::class)
                ->update(['username' => $noRegBaru]);
        }
    }
}
