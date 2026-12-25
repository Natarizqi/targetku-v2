<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPaketTrialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('data_instansi', function (Blueprint $table) {
            $table->renameColumn('paket_id', 'subscribe_id');
        });

        Schema::rename('master_paket_trial', 'master_subscribe');

        Schema::table('master_subscribe', function (Blueprint $table) {
            $table->renameColumn('lama_masa_trial', 'lama_masa_subscribe');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('master_subscribe', function (Blueprint $table) {
            $table->renameColumn('lama_masa_subscribe', 'lama_masa_trial');
        });

        Schema::table('data_instansi', function (Blueprint $table) {
            $table->renameColumn('subscribe_id', 'paket_id');
        });

        Schema::rename('master_subscribe', 'master_paket_trial');
    }
}
