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

class SettingPaketSubscribeManajemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Paket Subscribe Manajemen',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'setting.paket-subscribe-manajemen.index',
                'keterangan' => 'Halaman Paket Subscribe Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.paket-subscribe-manajemen.store',
                'keterangan' => 'Simpan Paket Subscribe Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.paket-subscribe-manajemen.edit',
                'keterangan' => 'Edit Paket Subscribe Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.paket-subscribe-manajemen.update',
                'keterangan' => 'Update Paket Subscribe Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.paket-subscribe-manajemen.destroy',
                'keterangan' => 'Hapus Paket Subscribe Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'setting.paket-subscribe-manajemen.datatable',
                'keterangan' => 'Datatable Paket Subscribe Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Paket Subscribe Manajemen')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Paket Subscribe Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Paket Subscribe Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Paket Subscribe Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Paket Subscribe Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Paket Subscribe Manajemen')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Paket Subscribe Manajemen', 'Datatable Paket Subscribe Manajemen'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Paket Subscribe Manajemen')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Paket Subscribe Manajemen'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Paket Subscribe Manajemen')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Paket Subscribe Manajemen', 'Update Paket Subscribe Manajemen'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Paket Subscribe Manajemen')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Paket Subscribe Manajemen'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

    }
}
