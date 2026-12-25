<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeederKpi extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            KpiMasterAreaKinerjaUtamaSeeder::class,
            KpiMasterNamaKpiSeeder::class,
            KpiDataSeeder::class,
            KpiLihatSeeder::class,
            KpiProgramKerjaSeeder::class
        ]);
    }
}
