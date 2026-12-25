<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('premium_bonus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->text('nama_thumbnail')->nullable();
            $table->string('type_thumbnail')->nullable();
            $table->string('ukuran_thumbnail')->nullable();
            $table->enum('unggulan', ['ya', 'tidak'])->default('tidak');
            $table->timestamps();
        });

        Schema::create('premium_bonus_file', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('premium_bonus_id');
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
        Schema::dropIfExists('premium_bonus');
        Schema::dropIfExists('premium_bonus_file');
    }
};
