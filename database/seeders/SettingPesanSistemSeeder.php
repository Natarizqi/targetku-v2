<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class SettingPesanSistemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Pesan Sistem',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'setting.pesan-sistem.datatable',
                'keterangan' => 'Datatable Pesan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.pesan-sistem.index',
                'keterangan' => 'Halaman Pesan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.pesan-sistem.store',
                'keterangan' => 'Simpan Pesan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.pesan-sistem.edit',
                'keterangan' => 'Edit Pesan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.pesan-sistem.update',
                'keterangan' => 'Update Pesan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.pesan-sistem.destroy',
                'keterangan' => 'Hapus Pesan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Pesan Sistem')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Pesan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Pesan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Pesan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Pesan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Pesan Sistem')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Pesan Sistem', 'Datatable Pesan Sistem'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Pesan Sistem')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Pesan Sistem'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Pesan Sistem')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Pesan Sistem', 'Update Pesan Sistem'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Pesan Sistem')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Pesan Sistem'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
