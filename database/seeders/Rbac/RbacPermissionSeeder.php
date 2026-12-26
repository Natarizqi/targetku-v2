<?php

namespace Database\Seeders\Rbac;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\GrupPermission;
use App\Models\Permission;
use App\Models\RoutePermission;

class RbacPermissionSeeder extends Seeder
{
    /**
     * Daftar modul permission seeder resmi.
     * Tambah class seeder modul baru di sini bila aplikasi memiliki modul baru.
     *
     * @var list<class-string<BasePermissionSeeder>>
     */
    protected array $moduleSeeders = [
        UserPermissionSeeder::class,
        SettingPermissionSeeder::class,
        InstansiPermissionSeeder::class,
        KpiPermissionSeeder::class,
        ProgramKerjaPermissionSeeder::class,
    ];

    /**
     * Sinkronisasi penuh seluruh grup permission, route permission, dan permission dari semua modul,
     * bersihkan data RBAC usang secara aman, lalu sinkronkan role Super Admin.
     */
    public function run(): void
    {
        $mergedDefinitions = $this->collectDefinitions();

        DB::transaction(function () use ($mergedDefinitions): void {
            BasePermissionSeeder::upsertRoutesAndGroups($mergedDefinitions);
            $activePermissionNames = BasePermissionSeeder::syncPermissions($mergedDefinitions);

            $this->pruneObsoleteRbacData($mergedDefinitions, $activePermissionNames);
            BasePermissionSeeder::grantToSuperAdmin($activePermissionNames, replaceAll: true);
        });

        BasePermissionSeeder::flushPermissionCache();
    }

    /**
     * Kumpulkan seluruh definisi RBAC dari semua module seeder.
     *
     * @return array<string, array{routes: array<string, string>, permissions: array<string, list<string>>}>
     */
    protected function collectDefinitions(): array
    {
        $all = [];

        foreach ($this->moduleSeeders as $seederClass) {
            /** @var BasePermissionSeeder $seeder */
            $seeder = app($seederClass);

            foreach ($seeder->definitions() as $groupName => $config) {
                $all[$groupName] = $config;
            }
        }

        return $all;
    }

    /**
     * Hapus route_permission, permissions, dan grup_permission yang tidak lagi didefinisikan.
     * Role assignment untuk permission yang masih aktif tetap terjaga 100%.
     *
     * @param  array<string, array{routes: array<string, string>, permissions: array<string, list<string>>}>  $definitions
     * @param  list<string>  $activePermissionNames
     */
    protected function pruneObsoleteRbacData(array $definitions, array $activePermissionNames): void
    {
        $activeGroups = array_keys($definitions);
        $activeRoutes = [];

        foreach ($definitions as $config) {
            foreach (array_keys($config['routes'] ?? []) as $routeName) {
                $activeRoutes[$routeName] = true;
            }

            foreach ($config['permissions'] ?? [] as $routeNames) {
                foreach ($routeNames as $routeName) {
                    $activeRoutes[$routeName] = true;
                }
            }
        }

        $obsoletePermissionIds = Permission::whereNotIn('name', $activePermissionNames)
            ->pluck('id')
            ->all();

        if ($obsoletePermissionIds !== []) {
            DB::table('menu_permission')->whereIn('permission_id', $obsoletePermissionIds)->delete();
            DB::table('permission_has_route_permission')->whereIn('permission_id', $obsoletePermissionIds)->delete();
            DB::table('role_has_permissions')->whereIn('permission_id', $obsoletePermissionIds)->delete();
            DB::table('model_has_permissions')->whereIn('permission_id', $obsoletePermissionIds)->delete();
            Permission::whereIn('id', $obsoletePermissionIds)->delete();
        }

        $obsoleteRouteIds = RoutePermission::whereNotIn('name', array_keys($activeRoutes))
            ->pluck('id')
            ->all();

        if ($obsoleteRouteIds !== []) {
            DB::table('permission_has_route_permission')->whereIn('route_permission_id', $obsoleteRouteIds)->delete();
            RoutePermission::whereIn('id', $obsoleteRouteIds)->delete();
        }

        GrupPermission::whereNotIn('name', $activeGroups)->delete();
    }
}
