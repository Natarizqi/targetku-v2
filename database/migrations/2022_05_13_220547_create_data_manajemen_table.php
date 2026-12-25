<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataManajemenTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_manajemen', function (Blueprint $table) {
            $table->id();
            $table->string('noreg', 20);
            $table->string('nama_lengkap', 255)->nullable();
            $table->string('gelar_depan', 100)->nullable();
            $table->string('gelar_belakang', 100)->nullable();
            $table->enum('kelamin', ['L', 'P'])->default('L')->nullable();
            $table->string('jabatan', 100);
            $table->enum('status', ['Y', 'N'])->default('Y');
            $table->bigInteger('instansi_id');
            $table->string('no_hp', 100)->nullable();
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
        Schema::dropIfExists('data_manajemen');
    }
}
