<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDataInstansiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('data_instansi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi');
            $table->string('kode_instansi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('email',100)->nullable();
            $table->string('telepon',100)->nullable();
            $table->enum('status', ['Y', 'N'])->default('Y');
            $table->enum('status_reg', ['Setuju', 'Ditolak', 'Menunggu'])->default('Menunggu');
            $table->text('surat_pernyataan')->nullable();
            $table->text('logo_instansi')->nullable();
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
        Schema::dropIfExists('data_instansi');
    }
}
