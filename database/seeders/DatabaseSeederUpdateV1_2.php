<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeederUpdateV1_2 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            ProkerLaporanByManajemenSeeder::class,
            ProkerLaporanByProgramKerjaSeeder::class,
            KpiLaporanDataSeeder::class,
            KpiDataSeeder::class,
            ProkerSemuaSeeder::class,
        ]);
    }
}
