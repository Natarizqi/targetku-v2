<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeederInstansi extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            InstansiDataSeeder::class,
            InstansiDataManajemenSeeder::class,
            InstansiDataKaryawanSeeder::class,
            InstansiSettingProfilSeeder::class,
            InstansiForumSeeder::class,
            InstansiEDokumenSeeder::class
        ]);
    }
}
