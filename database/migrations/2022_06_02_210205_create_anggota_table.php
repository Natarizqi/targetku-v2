<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAnggotaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //Table Anggota
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            $table->string('nama_anggota');
            $table->bigInteger('instansi_id');
            $table->timestamps();
        });

        //Pivot
        Schema::create('program_kerja_pekerjaan_anggota', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pekerjaan_id');
            $table->bigInteger('anggota_id');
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
        Schema::dropIfExists('anggota');
        Schema::dropIfExists('program_kerja_pekerjaan_anggota');
    }
}
