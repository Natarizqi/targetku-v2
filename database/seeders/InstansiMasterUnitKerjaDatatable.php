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

class InstansiMasterUnitKerjaDatatable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Master Unit Kerja',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'data-pegawai.unit-kerja.datatable',
                'keterangan' => 'Datatable Master Unit Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.unit-kerja.index',
                'keterangan' => 'Halaman Master Unit Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.unit-kerja.store',
                'keterangan' => 'Simpan Master Unit Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.unit-kerja.edit',
                'keterangan' => 'Edit Master Unit Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.unit-kerja.update',
                'keterangan' => 'Update Master Unit Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.unit-kerja.destroy',
                'keterangan' => 'Hapus Master Unit Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.unit-kerja-list.show',
                'keterangan' => 'List Data Unit Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Master Unit Kerja')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Master Unit Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Master Unit Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Master Unit Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Master Unit Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Master Unit Kerja')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Halaman Master Unit Kerja',
            'Datatable Master Unit Kerja'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Master Unit Kerja')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Master Unit Kerja'
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Master Unit Kerja')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Master Unit Kerja',
            'Update Master Unit Kerja'
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Master Unit Kerja')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Master Unit Kerja'
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
