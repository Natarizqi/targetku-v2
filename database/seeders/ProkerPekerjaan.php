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

class ProkerPekerjaan extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Pekerjaan',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.pekerjaan.index',
                'keterangan' => 'Halaman Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.store',
                'keterangan' => 'Simpan Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.edit',
                'keterangan' => 'Edit Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.update',
                'keterangan' => 'Update Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.destroy',
                'keterangan' => 'Hapus Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.datatable',
                'keterangan' => 'Datatable Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.export-excel',
                'keterangan' => 'Export Excel Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.export-pdf',
                'keterangan' => 'Export PDF Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.pilih-leader',
                'keterangan' => 'Pilih Leader Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.validasi',
                'keterangan' => 'Validasi Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.import.store',
                'keterangan' => 'Import Pekerjaan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.pekerjaan.update-biaya',
                'keterangan' => 'Update Biaya Digunakan Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Pekerjaan')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Validasi Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Import Pekerjaan',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Pekerjaan')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Pekerjaan', 'Datatable Pekerjaan', 'Export Excel Pekerjaan', 'Export PDF Pekerjaan'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Pekerjaan')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Pekerjaan', 'Pilih Leader Pekerjaan', 'Update Biaya Digunakan Program Kerja'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Pekerjaan')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Pekerjaan', 'Update Pekerjaan', 'Pilih Leader Pekerjaan', 'Update Biaya Digunakan Program Kerja'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Pekerjaan')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Pekerjaan'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

        // Permission 5
        $permission5 = Permission::where('name', 'Validasi Pekerjaan')->first();
        $routePermission5 = RoutePermission::whereIn('keterangan', ['Validasi Pekerjaan'])->get()->pluck('id');
        $permission5->routePermissions()->syncWithoutDetaching($routePermission5);

        // Permission 6
        $permission6 = Permission::where('name', 'Import Pekerjaan')->first();
        $routePermission6 = RoutePermission::whereIn('keterangan', ['Import Pekerjaan'])->get()->pluck('id');
        $permission6->routePermissions()->syncWithoutDetaching($routePermission6);
    }
}
