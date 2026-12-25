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

class ProkerMasterPrioritasPekerjaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Prioritas Pekerjaan',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'prioritas-pekerjaan.datatable',
                'keterangan' => 'Datatable Prioritas Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'prioritas-pekerjaan.index',
                'keterangan' => 'Halaman Prioritas Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'prioritas-pekerjaan.store',
                'keterangan' => 'Simpan Prioritas Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'prioritas-pekerjaan.edit',
                'keterangan' => 'Edit Prioritas Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'prioritas-pekerjaan.update',
                'keterangan' => 'Update Prioritas Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'prioritas-pekerjaan.destroy',
                'keterangan' => 'Hapus Prioritas Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Prioritas Pekerjaan')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Prioritas Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Prioritas Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Prioritas Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Prioritas Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Prioritas Pekerjaan')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Prioritas Pekerjaan', 'Datatable Prioritas Pekerjaan'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Prioritas Pekerjaan')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Prioritas Pekerjaan'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Prioritas Pekerjaan')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Prioritas Pekerjaan', 'Update Prioritas Pekerjaan'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Prioritas Pekerjaan')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Prioritas Pekerjaan'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}