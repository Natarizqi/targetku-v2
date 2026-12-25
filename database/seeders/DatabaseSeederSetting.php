<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeederSetting extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            SettingMenuSeeder::class,
            SettingPesanSistemSeeder::class,
            SettingTermSeeder::class,
            SettingTampilanSeeder::class,
            SettingPaketSubscribeSeeder::class,
            SettingPaketSubscribeManajemenSeeder::class
        ]);
    }
}
