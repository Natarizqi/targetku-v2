<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class ProkerLaporanByManajemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Laporan Program Kerja By Manajemen',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.laporan-by-manajemen.index',
                'keterangan' => 'Halaman Laporan Program Kerja By Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.laporan-by-manajemen.export-excel',
                'keterangan' => 'Export Excel Laporan Program Kerja By Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.laporan-by-manajemen.export-pdf',
                'keterangan' => 'Export PDF Laporan Program Kerja By Manajemen',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Laporan Program Kerja By Manajemen')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Laporan Program Kerja By Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Laporan Program Kerja By Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Laporan Program Kerja By Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Laporan Program Kerja By Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Export Laporan Program Kerja By Manajemen',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Laporan Program Kerja By Manajemen')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Laporan Program Kerja By Manajemen', 'Datatable Laporan Program Kerja By Manajemen'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission Export
        $permissionExport = Permission::where('name', 'Export Laporan Program Kerja By Manajemen')->first();
        $routePermissionExport = RoutePermission::whereIn('keterangan', ['Export Excel Laporan Program Kerja By Manajemen', 'Export PDF Laporan Program Kerja By Manajemen'])->get()->pluck('id');
        $permissionExport->routePermissions()->syncWithoutDetaching($routePermissionExport);
    }
}
