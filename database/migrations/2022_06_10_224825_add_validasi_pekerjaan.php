<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddValidasiPekerjaan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('program_kerja_pekerjaan', function (Blueprint $table) {
            $table->enum('status_validasi', ['Y', 'N'])->default('N')->after('leader_id');
            $table->bigInteger('validator_id')->nullable()->after('status_validasi');
            $table->datetime('waktu_validasi')->nullable()->after('validator_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

        Schema::table('program_kerja_pekerjaan', function (Blueprint $table) {
            $table->dropColumn('status_validasi');
            $table->dropColumn('validator_id');
            $table->dropColumn('waktu_validasi');
        });
    }
}
