<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class SettingPremiumBonusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data Premium Bonus',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'premium-bonus.datatable',
                'keterangan' => 'Datatable Data Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.index',
                'keterangan' => 'Halaman Data Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.store',
                'keterangan' => 'Simpan Data Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.edit',
                'keterangan' => 'Edit Data Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.update',
                'keterangan' => 'Update Data Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.destroy',
                'keterangan' => 'Hapus Data Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.file-upload.store',
                'keterangan' => 'Upload Thumbnail Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.file-upload.destroy',
                'keterangan' => 'Hapus Upload Thumbnail Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.thumbnail.show',
                'keterangan' => 'Lihat File Thumbnail Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.file-upload-main.destroy',
                'keterangan' => 'Hapus File Thumbnail Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.lampiran-file.store',
                'keterangan' => 'Upload Lampiran File Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.lampiran-file.destroy',
                'keterangan' => 'Hapus Upload Lampiran File Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.lampian-file-main.show',
                'keterangan' => 'Lihat File Lampiran File Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'premium-bonus.lampiran-file-main.destroy',
                'keterangan' => 'Hapus File Lampiran File Premium Bonus',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Data Premium Bonus')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data Premium Bonus',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data Premium Bonus',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data Premium Bonus',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data Premium Bonus',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data Premium Bonus')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Datatable Data Premium Bonus',
            'Halaman Data Premium Bonus',
            'Lihat File Thumbnail Premium Bonus',
            'Lihat File Lampiran File Premium Bonus'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data Premium Bonus')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Data Premium Bonus',
            'Upload Thumbnail Premium Bonus',
            'Hapus Upload Thumbnail Premium Bonus',
            'Hapus File Thumbnail Premium Bonus',
            'Upload Lampiran File Premium Bonus',
            'Hapus Upload Lampiran File Premium Bonus',
            'Hapus File Lampiran File Premium Bonus',
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Data Premium Bonus')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Data Premium Bonus',
            'Update Data Premium Bonus',
            'Upload Thumbnail Premium Bonus',
            'Hapus Upload Thumbnail Premium Bonus',
            'Hapus File Thumbnail Premium Bonus',
            'Upload Lampiran File Premium Bonus',
            'Hapus Upload Lampiran File Premium Bonus',
            'Hapus File Lampiran File Premium Bonus',
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data Premium Bonus')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Data Premium Bonus',
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
