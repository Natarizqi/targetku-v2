<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProgramKerjaData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('program_kerja_data', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('instansi_id');
            $table->string('nama_program_kerja');
            $table->text('deskripsi')->nullable();
            $table->datetime('batas_waktu');
            $table->enum('status_program_kerja', ['aktif', 'tidak']);
            $table->enum('status_pengerjaan', ['berjalan', 'pending', 'selesai']);
            $table->bigInteger('leader_id');
            $table->timestamps();
        });

        Schema::create('program_kerja_user', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('program_kerja_id');
            $table->bigInteger('sdm_id');
            $table->timestamps();
        });

        Schema::create('program_kerja_biaya', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('program_kerja_id');
            $table->bigInteger('total_biaya');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('master_prioritas', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('warna')->nullable();
            $table->timestamps();
        });

        Schema::create('master_jenis_pekerjaan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::create('program_kerja_pekerjaan', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('program_kerja_id');
            $table->string('judul');
            $table->datetime('batas_waktu');
            $table->text('catatan')->nullable();
            $table->bigInteger('prioritas_id');
            $table->bigInteger('jenis_pekerjaan_id');
            $table->bigInteger('biaya');
            $table->enum('status_pekerjaan', ['todo', 'doing', 'done', 'pending']);
            $table->bigInteger('leader_id');
            $table->timestamps();
        });

        Schema::create('program_kerja_pekerjaan_member', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pekerjaan_id');
            $table->bigInteger('sdm_id');
            $table->timestamps();
        });

        Schema::create('program_kerja_pekerjaan_dokumen', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('pekerjaan_id');
            $table->text('nama_dokumen');
            $table->string('type_dokumen');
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
        Schema::dropIfExists('program_kerja_data');
        Schema::dropIfExists('program_kerja_user');
        Schema::dropIfExists('program_kerja_biaya');
        Schema::dropIfExists('master_prioritas');
        Schema::dropIfExists('master_jenis_pekerjaan');
        Schema::dropIfExists('program_kerja_pekerjaan');
        Schema::dropIfExists('program_kerja_pekerjaan_member');
        Schema::dropIfExists('program_kerja_pekerjaan_dokumen');    
    }
}
