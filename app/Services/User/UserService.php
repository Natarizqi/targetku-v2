<?php

namespace App\Services\User;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Models\Admin;
use App\Models\User;

class UserService
{
    /**
     * Buat akun Admin & User baru beserta opsional Role awal.
     */
    public function createUser(array $data): User
    {
        $shouldFlush = ! empty($data['role']) && is_array($data['role']);

        $user = DB::transaction(function () use ($data, $shouldFlush) {
            $admin = Admin::create([
                'username' => $data['username'],
            ]);

            $user = $admin->user()->create([
                'username' => $data['username'],
                'name' => $data['namaUser'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_aktif' => $data['statusUser'],
            ]);

            if (! empty($data['noHp'])) {
                User::where('id', $user->id)->update(['nohp' => $data['noHp']]);
            }

            if ($shouldFlush) {
                $user->roles()->sync($data['role']);
            }

            return $user;
        });

        if ($shouldFlush) {
            cache()->flush();
        }

        return $user;
    }

    /**
     * Perbarui data User dan Admin terkait secara atomik.
     */
    public function updateUser(int $id, array $data): bool
    {
        $user = User::find($id);

        if (! $user) {
            return false;
        }

        return DB::transaction(function () use ($user, $data) {
            User::where('id', $user->id)->update([
                'username' => $data['username'],
                'name' => $data['namaUser'],
                'email' => $data['email'],
                'is_aktif' => $data['statusUser'],
                'nohp' => $data['noHp'] ?? null,
            ]);

            if ($user->user_id && Admin::where('id', $user->user_id)->exists()) {
                Admin::where('id', $user->user_id)->update([
                    'username' => $data['username'],
                ]);
            }

            return true;
        });
    }

    /**
     * Ganti password user.
     */
    public function changePassword(int $id, string $password): bool
    {
        return DB::transaction(fn () => User::where('id', $id)->update([
            'password' => Hash::make($password),
        ]) > 0);
    }

    /**
     * Atur role user dan reset cache permission.
     */
    public function assignRoles(int $id, array $roleIds): bool
    {
        $user = User::find($id);

        if (! $user) {
            return false;
        }

        DB::transaction(fn () => $user->roles()->sync($roleIds));
        cache()->flush();

        return true;
    }

    /**
     * Hapus user dengan proteksi akun yang sedang login.
     *
     * @return array{ok: bool, message: string}
     */
    public function deleteUser(int $id, int $actorId): array
    {
        if ($id === $actorId) {
            return ['ok' => false, 'message' => 'Anda tidak dapat menghapus akun yang sedang login'];
        }

        $user = User::find($id);

        if (! $user || $user->type_web === 'user') {
            return ['ok' => false, 'message' => 'User gagal dihapus'];
        }

        $admin = Admin::find($user->user_id);

        if (! $admin) {
            return ['ok' => false, 'message' => 'User gagal dihapus'];
        }

        DB::transaction(function () use ($admin, $user) {
            $admin->delete();
            $user->delete();
        });

        cache()->flush();

        return ['ok' => true, 'message' => 'User berhasil dihapus'];
    }
}
