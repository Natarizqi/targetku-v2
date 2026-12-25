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

class KpiLihatSeeder extends Seeder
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
                'name' => 'data-kpi.detail.index',
                'keterangan' => 'Halaman Detail KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.detail.edit',
                'keterangan' => 'Edit Detail KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'data-kpi.detail.update',
                'keterangan' => 'Update Detail KPI',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Data KPI')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Detail KPI'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Data KPI')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Edit Detail KPI', 'Update Detail KPI'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);
    }
}