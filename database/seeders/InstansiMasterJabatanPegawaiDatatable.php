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

class InstansiMasterJabatanPegawaiDatatable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Master Jabatan Pegawai',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'data-pegawai.jabatan.datatable',
                'keterangan' => 'Datatable Master Jabatan Pegawai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.jabatan.index',
                'keterangan' => 'Halaman Master Jabatan Pegawai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.jabatan.store',
                'keterangan' => 'Simpan Master Jabatan Pegawai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.jabatan.edit',
                'keterangan' => 'Edit Master Jabatan Pegawai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.jabatan.update',
                'keterangan' => 'Update Master Jabatan Pegawai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.jabatan.destroy',
                'keterangan' => 'Hapus Master Jabatan Pegawai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-pegawai.jabatan-list.show',
                'keterangan' => 'List Data Jabatan Pegawai',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Master Jabatan Pegawai')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Master Jabatan Pegawai',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Master Jabatan Pegawai',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Master Jabatan Pegawai',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Master Jabatan Pegawai',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Master Jabatan Pegawai')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Halaman Master Jabatan Pegawai',
            'Datatable Master Jabatan Pegawai'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Master Jabatan Pegawai')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Master Jabatan Pegawai'
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Master Jabatan Pegawai')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Master Jabatan Pegawai',
            'Update Master Jabatan Pegawai'
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Master Jabatan Pegawai')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Master Jabatan Pegawai'
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
