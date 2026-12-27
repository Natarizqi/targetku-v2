<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class CheckAksesProker extends AbstractManajemenAccessScope
{
    public function apply(Builder $builder, Model $model): void
    {
        $manajemenId = $this->resolveRestrictedManajemenId();

        if ($manajemenId === null) {
            return;
        }

        // Aksi ubah/hapus pada entitas Program Kerja sendiri (bukan child pekerjaan/dokumen/anggota)
        // hanya diizinkan untuk Leader Program Kerja
        if ($this->isWriteAction() && $this->isProgramKerjaWriteRoute()) {
            $builder->where('program_kerja_data.leader_id', $manajemenId);

            return;
        }

        // Aksi baca maupun aksi pada child pekerjaan/dokumen/anggota tetap mengizinkan
        // Leader Pekerjaan mengakses Proker induknya (izin detail per aksi diatur di CheckAksesPekerjaan & controller)
        $builder->where(function (Builder $query) use ($manajemenId): void {
            $query->where('program_kerja_data.leader_id', $manajemenId)
                ->orWhereHas('pekerjaan', function (Builder $subQuery) use ($manajemenId): void {
                    $subQuery->where('program_kerja_pekerjaan.leader_id', $manajemenId)
                        ->withoutGlobalScope(CheckAksesPekerjaan::class);
                });
        });
    }

    private function isProgramKerjaWriteRoute(): bool
    {
        $routeName = Route::currentRouteName() ?? '';

        return str_starts_with($routeName, 'program-kerja.semua.')
            || str_starts_with($routeName, 'program-kerja.pengaturan.')
            || str_starts_with($routeName, 'program-kerja.biaya.')
            || str_starts_with($routeName, 'program-kerja.kpi.')
            || str_starts_with($routeName, 'program-kerja.unit-kerja.');
    }
}
