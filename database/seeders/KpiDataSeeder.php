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

class KpiDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Data KPI',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'data-kpi.index',
                'keterangan' => 'Halaman Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.datatable',
                'keterangan' => 'Datatable Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.store',
                'keterangan' => 'Simpan Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.edit',
                'keterangan' => 'Edit Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.update',
                'keterangan' => 'Update Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.destroy',
                'keterangan' => 'Hapus Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.export-excel',
                'keterangan' => 'Export Excel Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.export-pdf',
                'keterangan' => 'Export PDF Data KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Data KPI')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Export Data KPI',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data KPI')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Data KPI', 'Datatable Data KPI'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data KPI')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Data KPI', 'List Area Kinerja Utama', 'List Nama KPI'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Data KPI')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Data KPI', 'Update Data KPI', 'List Area Kinerja Utama', 'List Nama KPI'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Data KPI')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Data KPI'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

        // Permission Export
        $permissionExport = Permission::where('name', 'Export Data KPI')->first();
        $routePermissionExport = RoutePermission::whereIn('keterangan', ['Export Excel Data KPI', 'Export PDF Data KPI'])->get()->pluck('id');
        $permissionExport->routePermissions()->syncWithoutDetaching($routePermissionExport);
    }
}
