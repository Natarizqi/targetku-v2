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

class InstansiDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data Instansi',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'data-instansi.index',
                'keterangan' => 'Halaman Data Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.store',
                'keterangan' => 'Simpan Data Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.edit',
                'keterangan' => 'Edit Data Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.update',
                'keterangan' => 'Update Data Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.destroy',
                'keterangan' => 'Hapus Data Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.datatable',
                'keterangan' => 'Datatable Data Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.unduh-surat',
                'keterangan' => 'Unduh Surat Pernyataan Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.riwayat-subscribe',
                'keterangan' => 'Riwayat Subscribe Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.edit-akun-user',
                'keterangan' => 'Edit Akun User Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-instansi.update-akun-user',
                'keterangan' => 'Update Akun User Instansi',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Data Instansi')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data Instansi',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Unduh Surat Pernyataan Instansi',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data Instansi',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data Instansi',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data Instansi',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Akun User Instansi',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data Instansi')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Data Instansi', 'Datatable Data Instansi', 'Riwayat Subscribe Instansi'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data Instansi')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Data Instansi'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Data Instansi')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Data Instansi', 'Update Data Instansi'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data Instansi')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Data Instansi'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

        // Permission 5
        $permission5 = Permission::where('name', 'Unduh Surat Pernyataan Instansi')->first();
        $routePermission5 = RoutePermission::whereIn('keterangan', ['Unduh Surat Pernyataan Instansi'])->get()->pluck('id');
        $permission5->routePermissions()->syncWithoutDetaching($routePermission5);

        // Permission 6
        $permission6 = Permission::where('name', 'Edit Akun User Instansi')->first();
        $routePermission6 = RoutePermission::whereIn('keterangan', ['Edit Akun User Instansi', 'Update Akun User Instansi'])->get()->pluck('id');
        $permission6->routePermissions()->syncWithoutDetaching($routePermission6);
    }
}
