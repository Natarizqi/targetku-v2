<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyProgramKerjaUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('program_kerja_user', function (Blueprint $table) {
            $table->renameColumn('sdm_id', 'manajemen_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('program_kerja_user', function (Blueprint $table) {
            $table->renameColumn('manajemen_id', 'sdm_id');
        });
    }
}
