<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddForumPerPekerjaan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('program_kerja_pekerjaan', function (Blueprint $table) {
            $table->bigInteger('forum_id')->nullable()->after('waktu_validasi');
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
            $table->dropColumn('forum_id');
        });
    }
}
