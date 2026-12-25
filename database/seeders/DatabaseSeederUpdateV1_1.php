<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeederUpdateV1_1 extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            InstansiMasterJabatanPegawaiDatatable::class,
            InstansiMasterUnitKerjaDatatable::class,
            InstansiDataManajemenSeeder::class,
            ProkerUnitKerjaSeeder::class
        ]);
    }
}
