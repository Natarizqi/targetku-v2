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

class ProkerDokumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Dokumen Program Kerja',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'program-kerja.dokumen.index',
                'keterangan' => 'Halaman Dokumen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.dokumen.show',
                'keterangan' => 'Lihat Dokumen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.dokumen.upload.store',
                'keterangan' => 'Upload Dokumen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'program-kerja.dokumen.hapus.destroy',
                'keterangan' => 'Hapus Dokumen Program Kerja',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission = GrupPermission::where('name', 'Dokumen Program Kerja')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Dokumen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Dokumen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Dokumen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Dokumen Program Kerja',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Dokumen Program Kerja')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Dokumen Program Kerja', 'Lihat Dokumen Program Kerja'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Dokumen Program Kerja')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Upload Dokumen Program Kerja'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Dokumen Program Kerja')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Dokumen Program Kerja'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);
    }
}