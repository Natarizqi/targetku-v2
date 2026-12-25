<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterPaketTrialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_paket_trial', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->integer('lama_masa_trial');
            $table->timestamps();
        });

        Schema::table('data_instansi', function (Blueprint $table) {
            $table->integer('paket_id')->nullable()->after('expired_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_paket_trial');

        Schema::table('data_instansi', function (Blueprint $table) {
            $table->dropColumn('paket_id');
        });
    }
}
