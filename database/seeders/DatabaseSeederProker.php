<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeederProker extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            ProkerMasterJenisPekerjaanSeeder::class,
            ProkerMasterPrioritasPekerjaanSeeder::class,
            ProkerMasterKategoriProkerSeeder::class,
            ProkerSemuaSeeder::class,
            ProkerLaporanByManajemenSeeder::class,
            ProkerLaporanByProgramKerjaSeeder::class,
            ProkerLihatSeeder::class,
            ProkerBiayaSeeder::class,
            ProkerDokumenSeeder::class,
            ProkerPekerjaan::class,
            ProkerPengaturanSeeder::class,
            ProkerManajemenSeeder::class,
            ProkerAnggotaSeeder::class,
            ProkerKpiSeeder::class
        ]);
    }
}
