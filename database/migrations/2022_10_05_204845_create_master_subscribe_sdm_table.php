<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMasterSubscribeSdmTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_subscribe_manajemen', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->integer('lama_masa_subscribe');
            $table->timestamps();
        });

        Schema::table('data_manajemen', function (Blueprint $table) {
            $table->integer('subscribe_id')->after('jabatan')->nullable();
            $table->date('expired_date')->after('subscribe_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_subscribe_manajemen');

        Schema::table('data_manajemen', function (Blueprint $table) {
            $table->dropColumn('subscribe_id');
            $table->dropColumn('expired_date');
        });
    }
}
