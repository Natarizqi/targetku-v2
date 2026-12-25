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

class KpiProgramKerjaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('route_permission')->upsert([
            [
                'name' => 'data-kpi.program-kerja.store',
                'keterangan' => 'Simpan Program Kerja di KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.program-kerja.destroy',
                'keterangan' => 'Hapus Program Kerja di KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.list-program-kerja.show',
                'keterangan' => 'List Program Kerja di KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.list-program-kerja.datatable',
                'keterangan' => 'Datatable Program Kerja di KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::whereIn('name', ['Laporan Data KPI', 'Halaman Laporan Data KPI'])->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Datatable Program Kerja di KPI'])->get()->pluck('id');
        if ($permission1) {
            $permission1->routePermissions()->syncWithoutDetaching($routePermission1);
        }
    }
}