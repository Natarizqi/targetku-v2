<?php

namespace App\Support\Tenancy;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Admin;
use App\Models\DataInstansi;
use App\Models\DataManajemen;
use App\Models\User;

class TenantContext
{
    private ?int $cachedUserId = null;

    private bool $resolved = false;

    private ?int $cachedInstansiId = null;

    private bool $resolving = false;

    public static function current(): self
    {
        return app(self::class);
    }

    public function user(): ?User
    {
        // Wajib pakai hasUser() (bukan Auth::check()) agar tidak memicu rekursi
        // saat SessionGuard -> CachedUserProvider::retrieveById() sedang eager-load relasi user().
        if (! Auth::hasUser()) {
            return null;
        }

        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    public function isAuthenticated(): bool
    {
        return $this->user() !== null;
    }

    public function isSuperAdmin(?User $user = null): bool
    {
        $user ??= $this->user();

        return $user !== null && $user->user_type === Admin::class;
    }

    public function shouldScope(): bool
    {
        $user = $this->user();

        return $user !== null && ! $this->isSuperAdmin($user);
    }

    /**
     * Resolusi instansi_id aktif secara aman tanpa memicu Eloquent Global Scope
     * (mencegah rekursi tak berujung saat DataManajemen / DataInstansi memiliki global scope).
     */
    public function instansiId(?User $user = null): ?int
    {
        $user ??= $this->user();

        if (! $user || $this->isSuperAdmin($user)) {
            return null;
        }

        if ($this->resolved && $this->cachedUserId === (int) $user->id) {
            return $this->cachedInstansiId;
        }

        if ($this->resolving) {
            return null;
        }

        $this->resolving = true;

        try {
            $instansiId = $this->resolveFromDatabase($user);
            $this->cachedUserId = (int) $user->id;
            $this->cachedInstansiId = $instansiId;
            $this->resolved = true;

            return $instansiId;
        } finally {
            $this->resolving = false;
        }
    }

    public function manajemenId(?User $user = null): ?int
    {
        $user ??= $this->user();

        if (! $user || $user->user_type !== DataManajemen::class || ! $user->user_id) {
            return null;
        }

        return (int) $user->user_id;
    }

    public function expiredDate(?User $user = null): ?string
    {
        $instansiId = $this->instansiId($user);

        if ($instansiId === null) {
            return null;
        }

        $date = DB::table('data_instansi')
            ->where('id', $instansiId)
            ->value('expired_date');

        return $date ? (string) $date : null;
    }

    public function forget(): void
    {
        $this->cachedUserId = null;
        $this->cachedInstansiId = null;
        $this->resolved = false;
    }

    private function resolveFromDatabase(User $user): ?int
    {
        if (! $user->user_id) {
            return null;
        }

        if ($user->user_type === DataInstansi::class) {
            $exists = DB::table('data_instansi')
                ->where('id', $user->user_id)
                ->exists();

            return $exists ? (int) $user->user_id : null;
        }

        if ($user->user_type === DataManajemen::class) {
            $instansiId = DB::table('data_manajemen')
                ->where('id', $user->user_id)
                ->value('instansi_id');

            return $instansiId ? (int) $instansiId : null;
        }

        return null;
    }
}
