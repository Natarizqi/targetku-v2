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

class KpiLaporanDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Laporan Data KPI',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.laporan-by-kpi.index',
                'keterangan' => 'Laporan Program Kerja By KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.laporan-kpi.datatable',
                'keterangan' => 'Datatable Program Kerja By KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.laporan-by-kpi.export-excel',
                'keterangan' => 'Export Excel Laporan Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.laporan-by-kpi.export-pdf',
                'keterangan' => 'Export PDF Laporan Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],

        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Laporan Data KPI')->first();
        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Laporan Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Laporan Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Laporan Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Laporan Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Export Laporan Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Laporan Data KPI')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', [
            'Laporan Program Kerja By KPI',
            'Datatable Program Kerja By KPI'
        ])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);
        
        // Permission Export
        $permissionExport = Permission::where('name', 'Export Laporan Data KPI')->first();
        $routePermissionExport = RoutePermission::whereIn('keterangan', [
            'Export Excel Laporan Data KPI',
            'Export PDF Laporan Data KPI'
        ])->get()->pluck('id');
        $permissionExport->routePermissions()->syncWithoutDetaching($routePermissionExport);
    }
}
