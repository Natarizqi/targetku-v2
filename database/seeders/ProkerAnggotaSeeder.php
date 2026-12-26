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

class ProkerAnggotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data Anggota Program Kerja',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.anggota.index',
                'keterangan' => 'Halaman Data Anggota Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja-pekerjaan.anggota.show',
                'keterangan' => 'Lihat Data Anggota Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja-pekerjaan.anggota.store',
                'keterangan' => 'Simpan Data Anggota Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja-pekerjaan.anggota.destroy',
                'keterangan' => 'Hapus Data Anggota Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja-pekerjaan.anggota.datatable',
                'keterangan' => 'Datatable Data Anggota Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Data Anggota Program Kerja')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data Anggota Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data Anggota Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data Anggota Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data Anggota Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data Anggota Program Kerja')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Data Anggota Program Kerja', 'Datatable Data Anggota Program Kerja', 'Lihat Data Anggota Program Kerja'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data Anggota Program Kerja')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Data Anggota Program Kerja'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data Anggota Program Kerja')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Data Anggota Program Kerja'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

        // Pastikan Super Admin mendapatkan semua permission Anggota Program Kerja
        $superAdmin = \Spatie\Permission\Models\Role::where('name', 'Super Admin')->first();
        if ($superAdmin) {
            $permNames = [
                'Halaman Data Anggota Program Kerja',
                'Simpan Data Anggota Program Kerja',
                'Edit Data Anggota Program Kerja',
                'Hapus Data Anggota Program Kerja',
            ];
            $superAdmin->givePermissionTo($permNames);
        }

        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        \Illuminate\Support\Facades\Cache::flush();
    }
}