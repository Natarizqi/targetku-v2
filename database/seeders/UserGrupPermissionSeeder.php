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

class UserGrupPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Grup Permission',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'grup-permission.datatable',
                'keterangan' => 'Datatable Grup Permission',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'grup-permission.index',
                'keterangan' => 'Halaman Grup Permission',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'grup-permission.store',
                'keterangan' => 'Simpan Grup Permission',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'grup-permission.edit',
                'keterangan' => 'Edit Grup Permission',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'grup-permission.update',
                'keterangan' => 'Update Grup Permission',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'grup-permission.destroy',
                'keterangan' => 'Hapus Grup Permission',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Grup Permission')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Grup Permission',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Grup Permission',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Grup Permission',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Grup Permission',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Grup Permission')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Grup Permission', 'Datatable Grup Permission'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Grup Permission')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Grup Permission'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Grup Permission')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Grup Permission', 'Update Grup Permission'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Grup Permission')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Grup Permission'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}