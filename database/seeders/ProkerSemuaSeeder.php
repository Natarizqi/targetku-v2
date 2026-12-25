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

class ProkerSemuaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Program Kerja',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.semua.index',
                'keterangan' => 'Halaman Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.datatable',
                'keterangan' => 'Datatable Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.store',
                'keterangan' => 'Simpan Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.edit',
                'keterangan' => 'Edit Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.update',
                'keterangan' => 'Update Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.destroy',
                'keterangan' => 'Hapus Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.pilihan-leader',
                'keterangan' => 'Pilihan Leader Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.export-excel',
                'keterangan' => 'Export Semua Program Kerja Excel',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.export-pdf',
                'keterangan' => 'Export Semua Program Kerja PDF',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.export-excel',
                'keterangan' => 'Export Semua Program Kerja Excel',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.semua.export-pdf',
                'keterangan' => 'Export Semua Program Kerja PDF',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Program Kerja')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Export Semua Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Export Semua Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Program Kerja')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Program Kerja', 'Datatable Program Kerja'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Program Kerja')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Program Kerja', 'Pilihan Leader Program Kerja'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Program Kerja')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Program Kerja', 'Update Program Kerja', 'Pilihan Leader Program Kerja'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Program Kerja')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Program Kerja'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

        // Permission 5
        $permission5 = Permission::where('name', 'Export Semua Program Kerja')->first();
        $routePermission5 = RoutePermission::whereIn('keterangan', ['Export Semua Program Kerja Excel', 'Export Semua Program Kerja PDF'])->get()->pluck('id');
        $permission5->routePermissions()->syncWithoutDetaching($routePermission5);
    }
}
