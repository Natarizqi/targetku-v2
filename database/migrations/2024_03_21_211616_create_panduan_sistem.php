<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePanduanSistem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('panduan_sistem', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->text('nama_thumbnail')->nullable();
            $table->string('type_thumbnail')->nullable();
            $table->string('ukuran_thumbnail')->nullable();
            $table->timestamps();
        });

        Schema::create('panduan_sistem_file', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('panduan_sistem_id');
            $table->text('nama_dokumen');
            $table->string('type_dokumen')->nullable();
            $table->string('ukuran_dokumen');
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
        Schema::dropIfExists('panduan_sistem');
        Schema::dropIfExists('panduan_sistem_file');
    }
}
