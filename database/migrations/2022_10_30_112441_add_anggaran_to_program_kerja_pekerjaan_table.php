<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAnggaranToProgramKerjaPekerjaanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('program_kerja_pekerjaan', function (Blueprint $table) {
            $table->bigInteger('anggaran')->nullable()->after('biaya');
            $table->bigInteger('biaya')->unsigned()->nullable()->change();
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
            $table->dropColumn('anggaran');
        });
    }
}
