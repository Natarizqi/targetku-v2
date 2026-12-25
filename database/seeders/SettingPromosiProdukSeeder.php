<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class SettingPromosiProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data Promosi Produk',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'promosi-produk.datatable',
                'keterangan' => 'Datatable Data Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.index',
                'keterangan' => 'Halaman Data Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.store',
                'keterangan' => 'Simpan Data Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.edit',
                'keterangan' => 'Edit Data Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.update',
                'keterangan' => 'Update Data Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.destroy',
                'keterangan' => 'Hapus Data Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.file-upload.store',
                'keterangan' => 'Upload Thumbnail Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.file-upload.destroy',
                'keterangan' => 'Hapus Upload Thumbnail Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.thumbnail.show',
                'keterangan' => 'Lihat File Thumbnail Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'promosi-produk.file-upload-main.destroy',
                'keterangan' => 'Hapus File Thumbnail Promosi Produk',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Data Promosi Produk')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data Promosi Produk',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data Promosi Produk',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data Promosi Produk',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data Promosi Produk',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data Promosi Produk')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Datatable Data Promosi Produk',
            'Halaman Data Promosi Produk',
            'Lihat File Thumbnail Promosi Produk'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data Promosi Produk')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Data Promosi Produk',
            'Upload Thumbnail Promosi Produk',
            'Hapus Upload Thumbnail Promosi Produk',
            'Hapus File Thumbnail Promosi Produk'
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Data Promosi Produk')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Data Promosi Produk',
            'Update Data Promosi Produk',
            'Upload Thumbnail Promosi Produk',
            'Hapus Upload Thumbnail Promosi Produk',
            'Hapus File Thumbnail Promosi Produk'
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data Promosi Produk')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Data Promosi Produk',
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
