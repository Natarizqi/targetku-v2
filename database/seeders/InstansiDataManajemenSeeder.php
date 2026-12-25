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

class InstansiDataManajemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data Manajemen',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'data-manajemen.index',
                'keterangan' => 'Halaman Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.store',
                'keterangan' => 'Simpan Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.edit',
                'keterangan' => 'Edit Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.update',
                'keterangan' => 'Update Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.destroy',
                'keterangan' => 'Hapus Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.datatable',
                'keterangan' => 'Datatable Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.preview',
                'keterangan' => 'Preview Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.import',
                'keterangan' => 'Import Data Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.reset',
                'keterangan' => 'Reset Akun Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-manajemen.update-subscribe',
                'keterangan' => 'Update Subscribe Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Data Manajemen')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Preview Data Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Import Data Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Reset Akun Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Update Subscribe Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data Manajemen')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Halaman Data Manajemen',
            'Datatable Data Manajemen'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data Manajemen')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Data Manajemen',
            'List Data Jabatan Pegawai',
            'List Data Unit Kerja'
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Data Manajemen')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Data Manajemen',
            'Update Data Manajemen',
            'List Data Jabatan Pegawai',
            'List Data Unit Kerja'
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data Manajemen')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Data Manajemen'
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

        // Permission 5
        $permission5 = Permission::where('name', 'Import Data Manajemen')->first();
        $routePermission5 = RoutePermission::whereIn('keterangan', [
            'Import Data Manajemen'
        ])->get()->pluck('id');
        $permission5->routePermissions()->syncWithoutDetaching($routePermission5);

        // Permission 6
        $permission6 = Permission::where('name', 'Reset Akun Manajemen')->first();
        $routePermission6 = RoutePermission::whereIn('keterangan', [
            'Reset Akun Manajemen'
        ])->get()->pluck('id');
        $permission6->routePermissions()->syncWithoutDetaching($routePermission6);

        // Permission 7
        $permission7 = Permission::where('name', 'Preview Data Manajemen')->first();
        $routePermission7 = RoutePermission::whereIn('keterangan', [
            'Preview Data Manajemen'
        ])->get()->pluck('id');
        $permission7->routePermissions()->syncWithoutDetaching($routePermission7);

        // Permission 8
        $permission8 = Permission::where('name', 'Update Subscribe Manajemen')->first();
        $routePermission8 = RoutePermission::whereIn('keterangan', [
            'Update Subscribe Manajemen'
        ])->get()->pluck('id');
        $permission8->routePermissions()->syncWithoutDetaching($routePermission8);
    }
}
