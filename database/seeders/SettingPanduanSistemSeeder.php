<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class SettingPanduanSistemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data Panduan Sistem',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'panduan-sistem.datatable',
                'keterangan' => 'Datatable Data Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.index',
                'keterangan' => 'Halaman Data Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.store',
                'keterangan' => 'Simpan Data Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.edit',
                'keterangan' => 'Edit Data Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.update',
                'keterangan' => 'Update Data Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.destroy',
                'keterangan' => 'Hapus Data Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.file-upload.store',
                'keterangan' => 'Upload Thumbnail Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.file-upload.destroy',
                'keterangan' => 'Hapus Upload Thumbnail Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.thumbnail.show',
                'keterangan' => 'Lihat File Thumbnail Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.file-upload-main.destroy',
                'keterangan' => 'Hapus File Thumbnail Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.lampiran-file.store',
                'keterangan' => 'Upload Lampiran File Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.lampiran-file.destroy',
                'keterangan' => 'Hapus Upload Lampiran File Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.lampian-file-main.show',
                'keterangan' => 'Lihat File Lampiran File Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'panduan-sistem.lampiran-file-main.destroy',
                'keterangan' => 'Hapus File Lampiran File Panduan Sistem',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Data Panduan Sistem')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data Panduan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data Panduan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data Panduan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data Panduan Sistem',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data Panduan Sistem')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Datatable Data Panduan Sistem',
            'Halaman Data Panduan Sistem',
            'Lihat File Thumbnail Panduan Sistem',
            'Lihat File Lampiran File Panduan Sistem'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data Panduan Sistem')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Data Panduan Sistem',
            'Upload Thumbnail Panduan Sistem',
            'Hapus Upload Thumbnail Panduan Sistem',
            'Hapus File Thumbnail Panduan Sistem',
            'Upload Lampiran File Panduan Sistem',
            'Hapus Upload Lampiran File Panduan Sistem',
            'Hapus File Lampiran File Panduan Sistem',
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Data Panduan Sistem')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Data Panduan Sistem',
            'Update Data Panduan Sistem',
            'Upload Thumbnail Panduan Sistem',
            'Hapus Upload Thumbnail Panduan Sistem',
            'Hapus File Thumbnail Panduan Sistem',
            'Upload Lampiran File Panduan Sistem',
            'Hapus Upload Lampiran File Panduan Sistem',
            'Hapus File Lampiran File Panduan Sistem',
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data Panduan Sistem')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Data Panduan Sistem',
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
