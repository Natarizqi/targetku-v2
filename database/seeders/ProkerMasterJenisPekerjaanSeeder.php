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

class ProkerMasterJenisPekerjaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Jenis Pekerjaan',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'jenis-pekerjaan.datatable',
                'keterangan' => 'Datatable Jenis Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'jenis-pekerjaan.index',
                'keterangan' => 'Halaman Jenis Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'jenis-pekerjaan.store',
                'keterangan' => 'Simpan Jenis Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'jenis-pekerjaan.edit',
                'keterangan' => 'Edit Jenis Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'jenis-pekerjaan.update',
                'keterangan' => 'Update Jenis Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'jenis-pekerjaan.destroy',
                'keterangan' => 'Hapus Jenis Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Jenis Pekerjaan')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Jenis Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Jenis Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Jenis Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Jenis Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Jenis Pekerjaan')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Jenis Pekerjaan', 'Datatable Jenis Pekerjaan'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Jenis Pekerjaan')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Jenis Pekerjaan'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Jenis Pekerjaan')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Jenis Pekerjaan', 'Update Jenis Pekerjaan'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Jenis Pekerjaan')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Jenis Pekerjaan'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}