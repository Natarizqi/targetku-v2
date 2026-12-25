<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeederUser extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            UserRoutePermissionSeeder::class,
            UserGrupPermissionSeeder::class,
            UserPermissionSeeder::class,
            UserRoleSeeder::class,
            UserGantiPasswordSeeder::class
        ]);
    }
}
