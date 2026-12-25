<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataKpi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_kpi', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('instansi_id');
            $table->string('area_kinerja');
            $table->string('nama');
            $table->string('target');
            $table->integer('tahun');
            $table->integer('bobot');
            $table->bigInteger('pembanding_id');
            $table->bigInteger('unit_pengukuran_id');
            $table->string('realisasi')->nullable();
            $table->integer('skor_akhir')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_kpi');
    }
}
