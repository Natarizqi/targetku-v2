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

class KpiMasterAreaKinerjaUtamaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Area Kinerja Utama',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'area-kinerja-utama.datatable',
                'keterangan' => 'Datatable Area Kinerja Utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'area-kinerja-utama.index',
                'keterangan' => 'Halaman Area Kinerja Utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'area-kinerja-utama.store',
                'keterangan' => 'Simpan Area Kinerja Utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'area-kinerja-utama.edit',
                'keterangan' => 'Edit Area Kinerja Utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'area-kinerja-utama.update',
                'keterangan' => 'Update Area Kinerja Utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'area-kinerja-utama.destroy',
                'keterangan' => 'Hapus Area Kinerja Utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'area-kinerja-utama.list.show',
                'keterangan' => 'List Area Kinerja Utama',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Area Kinerja Utama')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Area Kinerja Utama',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Area Kinerja Utama',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Area Kinerja Utama',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Area Kinerja Utama',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Area Kinerja Utama')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Area Kinerja Utama', 'Datatable Area Kinerja Utama'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Area Kinerja Utama')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Area Kinerja Utama'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Area Kinerja Utama')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Area Kinerja Utama', 'Update Area Kinerja Utama'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Area Kinerja Utama')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Area Kinerja Utama'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}
