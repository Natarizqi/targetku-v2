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

class SettingTampilanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Pengaturan Tampilan',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'pengaturan-tampilan.index',
                'keterangan' => 'Halaman Pengaturan Tampilan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'pengaturan-tampilan.show',
                'keterangan' => 'Lihat Pengaturan Tampilan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'pengaturan-tampilan.edit',
                'keterangan' => 'Edit Pengaturan Tampilan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'pengaturan-tampilan.upload',
                'keterangan' => 'Upload Pengaturan Tampilan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'pengaturan-tampilan.delete',
                'keterangan' => 'Hapus Upload Pengaturan Tampilan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Pengaturan Tampilan')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Pengaturan Tampilan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Pengaturan Tampilan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Pengaturan Tampilan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Pengaturan Tampilan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Pengaturan Tampilan')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Pengaturan Tampilan', 'Lihat Pengaturan Tampilan'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Pengaturan Tampilan')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Upload Pengaturan Tampilan'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Pengaturan Tampilan')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Pengaturan Tampilan'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Pengaturan Tampilan')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Upload Pengaturan Tampilan'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}