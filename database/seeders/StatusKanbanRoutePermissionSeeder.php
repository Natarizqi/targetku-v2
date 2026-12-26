<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\RoutePermission;
use Illuminate\Database\Seeder;

class StatusKanbanRoutePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $mappings = [
            [
                'route' => 'program-kerja.semua.update-status',
                'keterangan' => 'Ubah Cepat Status Program Kerja',
                'permissions' => ['Edit Program Kerja'],
            ],
            [
                'route' => 'program-kerja.pekerjaan.update-status',
                'keterangan' => 'Ubah Cepat Status Pekerjaan',
                'permissions' => ['Edit Pekerjaan'],
            ],
            [
                'route' => 'program-kerja.pekerjaan.kanban-data',
                'keterangan' => 'Data Kanban Board Pekerjaan',
                'permissions' => ['Halaman Pekerjaan'],
            ],
            [
                'route' => 'program-kerja.pekerjaan.show',
                'keterangan' => 'Detail Pekerjaan Program Kerja',
                'permissions' => ['Halaman Pekerjaan'],
            ],
            [
                'route' => 'program-kerja.list-kategori.show',
                'keterangan' => 'Daftar Kategori Program Kerja',
                'permissions' => ['Halaman Program Kerja'],
            ],
            [
                'route' => 'program-kerja.rencana-terpadu.index',
                'keterangan' => 'Halaman Rencana Terpadu (KPI, Proker, Pekerjaan)',
                'permissions' => ['Halaman Program Kerja'],
            ],
            [
                'route' => 'program-kerja.rencana-terpadu.options',
                'keterangan' => 'Opsi Dinamis Rencana Terpadu',
                'permissions' => ['Halaman Program Kerja'],
            ],
            [
                'route' => 'program-kerja.rencana-terpadu.store',
                'keterangan' => 'Simpan Rencana Terpadu',
                'permissions' => ['Simpan Program Kerja'],
            ],
        ];

        foreach ($mappings as $item) {
            $rp = RoutePermission::updateOrCreate(
                ['name' => $item['route']],
                ['keterangan' => $item['keterangan']]
            );

            $permIds = Permission::whereIn('name', $item['permissions'])->pluck('id')->all();
            if (! empty($permIds)) {
                $rp->permissions()->syncWithoutDetaching($permIds);
            }
        }

        // Bersihkan route_permission legacy/usang
        $obsoleteRoutes = [
            'project.pekerjaan.index',
            'project.pekerjaan.store',
            'project.pekerjaan.edit',
            'project.pekerjaan.update',
            'project.pekerjaan.destroy',
            'project.pekerjaan.datatable',
            'program-kerja.aktifitas.index',
            'program-kerja.unit-kerja.index',
            'program-kerja.anggota.index',
        ];

        RoutePermission::whereIn('name', $obsoleteRoutes)->get()->each(function (RoutePermission $rp) {
            $rp->permissions()->detach();
            $rp->delete();
        });

        // Pastikan Super Admin selalu memiliki semua permission aktif
        $superAdmin = Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $superAdmin->syncPermissions(Permission::pluck('name')->all());
        }

        cache()->flush();
    }
}
