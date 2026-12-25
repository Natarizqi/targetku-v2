<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTahunAreaKinerjaUtama extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('master_area_kinerja_utama', function (Blueprint $table) {
            $table->integer('tahun')->default('2025')->after('nama');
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
            $table->dropColumn('tahun');
        });
    }
}
