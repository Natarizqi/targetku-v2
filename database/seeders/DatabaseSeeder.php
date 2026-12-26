<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Database\Seeders\Rbac\RbacPermissionSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Sinkronisasi standar RBAC (Grup Permission, Route Permission, Permission, Role Super Admin)
     * dilanjutkan dengan sinkronisasi struktur Menu sidebar.
     */
    public function run(): void
    {
        $this->call([
            RbacPermissionSeeder::class,
            MenuLengkapSeeder::class,
        ]);
    }
}
