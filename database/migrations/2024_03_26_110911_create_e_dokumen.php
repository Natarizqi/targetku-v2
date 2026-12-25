<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEDokumen extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('e_dokumen', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->bigInteger('instansi_id')->nullable();
            $table->text('nama_dokumen')->nullable();
            $table->string('type_dokumen')->nullable();
            $table->string('ukuran_dokumen')->nullable();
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
        Schema::dropIfExists('e_dokumen');
    }
}
