<?php

namespace Database\Seeders;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RoutePermission;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstansiDataKaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('grup_permission')->upsert([
            'name' => 'Data Karyawan',
            'created_at' => $now,
            'updated_at' => $now,
        ], ['name'], ['updated_at']);

        DB::table('route_permission')->upsert([
            ['name' => 'data-karyawan.index', 'keterangan' => 'Halaman Data Karyawan', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'data-karyawan.datatable', 'keterangan' => 'Datatable Data Karyawan', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'data-karyawan.store', 'keterangan' => 'Simpan Data Karyawan', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'data-karyawan.edit', 'keterangan' => 'Edit Data Karyawan', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'data-karyawan.update', 'keterangan' => 'Update Data Karyawan', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'data-karyawan.destroy', 'keterangan' => 'Hapus Data Karyawan', 'created_at' => $now, 'updated_at' => $now],
        ], ['name'], ['keterangan', 'updated_at']);

        $grup = GrupPermission::where('name', 'Data Karyawan')->first();

        DB::table('permissions')->upsert([
            ['name' => 'Halaman Data Karyawan', 'guard_name' => 'web', 'grup_permission_id' => $grup->id, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Simpan Data Karyawan', 'guard_name' => 'web', 'grup_permission_id' => $grup->id, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Edit Data Karyawan', 'guard_name' => 'web', 'grup_permission_id' => $grup->id, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Hapus Data Karyawan', 'guard_name' => 'web', 'grup_permission_id' => $grup->id, 'created_at' => $now, 'updated_at' => $now],
        ], ['name'], ['guard_name', 'grup_permission_id', 'updated_at']);

        $mappings = [
            'Halaman Data Karyawan' => ['data-karyawan.index', 'data-karyawan.datatable'],
            'Simpan Data Karyawan' => ['data-karyawan.store'],
            'Edit Data Karyawan' => ['data-karyawan.edit', 'data-karyawan.update'],
            'Hapus Data Karyawan' => ['data-karyawan.destroy'],
        ];

        $createdPermIds = [];
        foreach ($mappings as $permName => $routes) {
            $perm = Permission::where('name', $permName)->first();
            if (! $perm) {
                continue;
            }
            $rpIds = RoutePermission::whereIn('name', $routes)->pluck('id');
            $perm->routePermissions()->syncWithoutDetaching($rpIds);
            $createdPermIds[] = $perm->id;
        }

        // Berikan akses ke role Super Admin, Admin Instansi, dan Manajemen (sesuai peran)
        foreach (Role::whereIn('name', ['Super Admin', 'Instansi', 'Admin Instansi'])->get() as $role) {
            $role->permissions()->syncWithoutDetaching($createdPermIds);
        }
    }
}
