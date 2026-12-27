<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Route;

use App\Support\Tenancy\TenantContext;

abstract class AbstractManajemenAccessScope implements Scope
{
    /**
     * Tentukan apakah user DataManajemen saat ini harus dibatasi pada request aktif.
     * Berlaku default di semua aksi (termasuk show, kanban-data, update-status, validasi, export).
     *
     * @return int|null Mengembalikan ID DataManajemen bila harus dibatasi, atau null bila bebas akses.
     */
    protected function resolveRestrictedManajemenId(): ?int
    {
        $tenant = TenantContext::current();
        $manajemenId = $tenant->manajemenId();

        if ($manajemenId === null) {
            return null;
        }

        $authUser = $tenant->user();

        if (! $authUser) {
            return null;
        }

        $authUser->loadMissing('roles');

        if ($authUser->roles->isEmpty()) {
            return null;
        }

        $isWriteAction = $this->isWriteAction();

        if ($isWriteAction) {
            $canModifyOthers = $authUser->roles->contains(fn ($role) => $role->ubah_data_user_lain === 'ya');

            return $canModifyOthers ? null : $manajemenId;
        }

        $canViewOthers = $authUser->roles->contains(fn ($role) => $role->lihat_data_user_lain === 'ya');

        return $canViewOthers ? null : $manajemenId;
    }

    protected function isWriteAction(): bool
    {
        $routeName = Route::currentRouteName() ?? '';
        $segments = explode('.', $routeName);
        $lastSegment = end($segments);

        // Endpoint POST khusus pembacaan/DataTables tetap diperlakukan sebagai read
        if (in_array($lastSegment, ['datatable', 'show', 'options', 'kanban-data'], true)) {
            return false;
        }

        if (in_array($lastSegment, ['edit', 'update', 'destroy', 'store', 'delete', 'update-status', 'validasi', 'update-biaya'], true)) {
            return true;
        }

        $request = request();

        return $request !== null && ! in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true);
    }
}
