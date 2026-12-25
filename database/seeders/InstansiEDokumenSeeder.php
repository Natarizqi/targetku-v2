<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class InstansiEDokumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data E Dokumen',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'e-dokumen.datatable',
                'keterangan' => 'Datatable Data E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.index',
                'keterangan' => 'Halaman Data E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.store',
                'keterangan' => 'Simpan Data E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.edit',
                'keterangan' => 'Edit Data E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.update',
                'keterangan' => 'Update Data E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.destroy',
                'keterangan' => 'Hapus Data E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.lampiran-file.store',
                'keterangan' => 'Upload E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.lampiran-file.destroy',
                'keterangan' => 'Hapus Upload E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.lampian-file-main.show',
                'keterangan' => 'Lihat File E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'e-dokumen.lampiran-file-main.destroy',
                'keterangan' => 'Hapus File E Dokumen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Data E Dokumen')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data E Dokumen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data E Dokumen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data E Dokumen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data E Dokumen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data E Dokumen')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Datatable Data E Dokumen',
            'Halaman Data E Dokumen',
            'Lihat File E Dokumen'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data E Dokumen')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', [
            'Simpan Data E Dokumen',
            'Upload E Dokumen',
            'Hapus Upload E Dokumen',
            'Hapus File E Dokumen'
        ])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Data E Dokumen')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', [
            'Edit Data E Dokumen',
            'Update Data E Dokumen',
            'Upload E Dokumen',
            'Hapus Upload E Dokumen',
            'Hapus File E Dokumen'
        ])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data E Dokumen')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', [
            'Hapus Data E Dokumen',
        ])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
