<?php

namespace Database\Seeders\Rbac;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\Role;
use App\Models\RoutePermission;

use Spatie\Permission\PermissionRegistrar;

abstract class BasePermissionSeeder extends Seeder
{
    /**
     * Definisi deklaratif grup permission, route, dan mapping permission -> route untuk modul ini.
     *
     * Format standar:
     * [
     *     'Nama Grup Permission' => [
     *         'routes' => [
     *             'nama.route.index' => 'Keterangan Route',
     *         ],
     *         'permissions' => [
     *             'Halaman Fitur' => ['nama.route.index', 'nama.route.datatable'],
     *         ],
     *     ],
     * ]
     *
     * @return array<string, array{routes: array<string, string>, permissions: array<string, list<string>>}>
     */
    abstract public function definitions(): array;

    /**
     * Jalankan sinkronisasi modul ini secara mandiri (aman dijalankan berulang / idempoten).
     */
    public function run(): void
    {
        $definitions = $this->definitions();

        DB::transaction(function () use ($definitions): void {
            static::upsertRoutesAndGroups($definitions);
            $permissionNames = static::syncPermissions($definitions);
            static::grantToSuperAdmin($permissionNames);
        });

        static::flushPermissionCache();
    }

    /**
     * Tahap 1: Upsert seluruh grup_permission dan route_permission.
     *
     * @param  array<string, array{routes: array<string, string>, permissions: array<string, list<string>>}>  $definitions
     */
    public static function upsertRoutesAndGroups(array $definitions): void
    {
        $now = now();
        $groupRows = [];
        $routeRows = [];

        foreach ($definitions as $groupName => $config) {
            $groupRows[$groupName] = [
                'name' => $groupName,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            foreach ($config['routes'] ?? [] as $routeName => $keterangan) {
                $routeRows[$routeName] = [
                    'name' => $routeName,
                    'keterangan' => $keterangan,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if ($groupRows !== []) {
            DB::table('grup_permission')->upsert(
                array_values($groupRows),
                ['name'],
                ['updated_at']
            );
        }

        if ($routeRows !== []) {
            DB::table('route_permission')->upsert(
                array_values($routeRows),
                ['name'],
                ['keterangan', 'updated_at']
            );
        }
    }

    /**
     * Tahap 2: Upsert seluruh permissions per grup dan sinkronkan relasi route_permission.
     *
     * @param  array<string, array{routes: array<string, string>, permissions: array<string, list<string>>}>  $definitions
     * @return list<string>
     */
    public static function syncPermissions(array $definitions): array
    {
        $now = now();
        $groupIds = GrupPermission::whereIn('name', array_keys($definitions))
            ->pluck('id', 'name')
            ->all();

        $permissionRows = [];
        $allReferencedRoutes = [];

        foreach ($definitions as $groupName => $config) {
            $groupId = $groupIds[$groupName] ?? null;

            foreach ($config['permissions'] ?? [] as $permissionName => $routeNames) {
                $permissionRows[$permissionName] = [
                    'name' => $permissionName,
                    'guard_name' => 'web',
                    'grup_permission_id' => $groupId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                foreach ($routeNames as $routeName) {
                    $allReferencedRoutes[$routeName] = true;
                }
            }
        }

        if ($permissionRows !== []) {
            DB::table('permissions')->upsert(
                array_values($permissionRows),
                ['name', 'guard_name'],
                ['grup_permission_id', 'updated_at']
            );
        }

        $routeIds = RoutePermission::whereIn('name', array_keys($allReferencedRoutes))
            ->pluck('id', 'name')
            ->all();

        $permissions = Permission::whereIn('name', array_keys($permissionRows))
            ->get()
            ->keyBy('name');

        foreach ($definitions as $config) {
            foreach ($config['permissions'] ?? [] as $permissionName => $routeNames) {
                $permission = $permissions->get($permissionName);

                if (! $permission) {
                    continue;
                }

                $attachIds = [];

                foreach (array_unique($routeNames) as $routeName) {
                    if (! isset($routeIds[$routeName])) {
                        $created = RoutePermission::firstOrCreate(
                            ['name' => $routeName],
                            ['keterangan' => $routeName]
                        );
                        $routeIds[$routeName] = $created->id;
                    }

                    $attachIds[] = $routeIds[$routeName];
                }

                $permission->routePermissions()->sync($attachIds);
            }
        }

        return array_keys($permissionRows);
    }

    /**
     * Pastikan role Super Admin memiliki daftar permission yang diberikan.
     *
     * @param  list<string>  $permissionNames
     */
    public static function grantToSuperAdmin(array $permissionNames, bool $replaceAll = false): void
    {
        $superAdmin = Role::where('name', 'Super Admin')->first();

        if (! $superAdmin) {
            return;
        }

        if ($replaceAll) {
            $superAdmin->syncPermissions($permissionNames);

            return;
        }

        if ($permissionNames !== []) {
            $superAdmin->givePermissionTo($permissionNames);
        }
    }

    /**
     * Bersihkan cache permission Spatie & cache aplikasi setelah perubahan RBAC.
     */
    public static function flushPermissionCache(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Cache::flush();
    }
}
