<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInstansiAreaKinerjaKpi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_area_kinerja_utama', function (Blueprint $table) {
            $table->bigInteger('instansi_id')->nullable()->after('nama');
            $table->enum('jenis_data', ['main', 'other'])->default('main')->after('instansi_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('master_area_kinerja_utama', function (Blueprint $table) {
            $table->dropColumn('instansi_id');
            $table->dropColumn('jenis_data');
        });
    }
}
