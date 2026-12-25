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

class ProkerManajemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data Manajemen Program Kerja',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.users.index',
                'keterangan' => 'Halaman Data Manajemen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'users-program-kerja.pilihan.show',
                'keterangan' => 'Lihat Data Manajemen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'users-program-kerja.pilihan.store',
                'keterangan' => 'Simpan Data Manajemen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'users-program-kerja.pilihan.destroy',
                'keterangan' => 'Hapus Data Manajemen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.users.datatable',
                'keterangan' => 'Datatable Data Manajemen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Data Manajemen Program Kerja')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data Manajemen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data Manajemen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data Manajemen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data Manajemen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data Manajemen Program Kerja')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Data Manajemen Program Kerja', 'Datatable Data Manajemen Program Kerja', 'Lihat Data Manajemen Program Kerja'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data Manajemen Program Kerja')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Data Manajemen Program Kerja'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data Manajemen Program Kerja')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Data Manajemen Program Kerja'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

    }
}