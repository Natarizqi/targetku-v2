<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class InstansiForumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('grup_permission')->upsert([
            'name' => 'Forum',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ], ['name'], ['created_at', 'updated_at']);

        DB::table('route_permission')->upsert([
            [
                'name' => 'forum.datatable',
                'keterangan' => 'Datatable Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum.index',
                'keterangan' => 'Halaman Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum.semua-bahasan',
                'keterangan' => 'Semua Bahasan Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum.show',
                'keterangan' => 'Lihat Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum.store',
                'keterangan' => 'Simpan Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum.edit',
                'keterangan' => 'Edit Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum.update',
                'keterangan' => 'Update Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum.destroy',
                'keterangan' => 'Hapus Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            //Forum Interaksi
            [
                'name' => 'forum-interaksi.join-forum',
                'keterangan' => 'Join Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum-interaksi.send-komentar',
                'keterangan' => 'Kirim Komentar Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum-interaksi.komentar.edit',
                'keterangan' => 'Edit Komentar Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum-interaksi.komentar.update',
                'keterangan' => 'Update Komentar Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'forum-interaksi.komentar.destroy',
                'keterangan' => 'Hapus Komentar Forum',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
        ], ['name'], ['keterangan', 'created_at', 'updated_at']);

        $grupPermission1 = GrupPermission::where('name', 'Forum')->first();

        DB::table('permissions')->upsert([
            [
                'name' => 'Halaman Forum',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Simpan Forum',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Edit Forum',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Hapus Forum',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Interaksi Forum',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ],
            [
                'name' => 'Moderasi Komentar Forum',
                'guard_name' => 'web',
                'grup_permission_id' => $grupPermission1->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]
        ], ['name'], ['guard_name', 'grup_permission_id', 'created_at', 'updated_at']);

        // Permission 1
        $permission1 = Permission::where('name', 'Halaman Forum')->first();
        $routePermission1 = RoutePermission::whereIn('keterangan', ['Halaman Forum', 'Datatable Forum', 'Semua Bahasan Forum', 'Lihat Forum'])->get()->pluck('id');
        $permission1->routePermissions()->syncWithoutDetaching($routePermission1);

        // Permission 2
        $permission2 = Permission::where('name', 'Simpan Forum')->first();
        $routePermission2 = RoutePermission::whereIn('keterangan', ['Simpan Forum'])->get()->pluck('id');
        $permission2->routePermissions()->syncWithoutDetaching($routePermission2);

        // Permission 3
        $permission3 = Permission::where('name', 'Edit Forum')->first();
        $routePermission3 = RoutePermission::whereIn('keterangan', ['Edit Forum', 'Update Forum'])->get()->pluck('id');
        $permission3->routePermissions()->syncWithoutDetaching($routePermission3);

        // Permission 4
        $permission4 = Permission::where('name', 'Hapus Forum')->first();
        $routePermission4 = RoutePermission::whereIn('keterangan', ['Hapus Forum'])->get()->pluck('id');
        $permission4->routePermissions()->syncWithoutDetaching($routePermission4);

        // Permission 5
        $permission5 = Permission::where('name', 'Interaksi Forum')->first();
        $routePermission5 = RoutePermission::whereIn('keterangan', ['Join Forum', 'Kirim Komentar Forum'])->get()->pluck('id');
        $permission5->routePermissions()->syncWithoutDetaching($routePermission5);

        // Permission 6
        $permission6 = Permission::where('name', 'Moderasi Komentar Forum')->first();
        $routePermission6 = RoutePermission::whereIn('keterangan', ['Hapus Komentar Forum', 'Edit Komentar Forum', 'Update Komentar Forum'])->get()->pluck('id');
        $permission6->routePermissions()->syncWithoutDetaching($routePermission6);
    }
}
