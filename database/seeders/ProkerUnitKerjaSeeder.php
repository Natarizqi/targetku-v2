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

class ProkerUnitKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Unit Kerja Program Kerja',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.unit-kerja.index',
                'keterangan' => 'Halaman Unit Kerja Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.unit-kerja.datatable',
                'keterangan' => 'Datatable Unit Kerja Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.unit-kerja.store',
                'keterangan' => 'Simpan Unit Kerja Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.unit-kerja.edit',
                'keterangan' => 'Edit Unit Kerja Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.unit-kerja.update',
                'keterangan' => 'Update Unit Kerja Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.unit-kerja.destroy',
                'keterangan' => 'Hapus Unit Kerja Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],

        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Unit Kerja Program Kerja')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Unit Kerja Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Unit Kerja Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Unit Kerja Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Unit Kerja Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Unit Kerja Program Kerja')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Halaman Unit Kerja Program Kerja',
            'Datatable Unit Kerja Program Kerja'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Unit Kerja Program Kerja')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Unit Kerja Program Kerja',
            'List Data Unit Kerja'
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Unit Kerja Program Kerja')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Unit Kerja Program Kerja',
            'Update Unit Kerja Program Kerja',
            'List Data Unit Kerja'
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Unit Kerja Program Kerja')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Unit Kerja Program Kerja'
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
