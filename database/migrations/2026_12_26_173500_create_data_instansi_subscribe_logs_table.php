<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('data_instansi_subscribe_logs')) {
            return;
        }

        Schema::create('data_instansi_subscribe_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('instansi_id')->index();
            $table->unsignedBigInteger('subscribe_id')->nullable();
            $table->string('nama_paket', 150);
            $table->unsignedInteger('lama_hari')->default(0);
            $table->enum('mode', ['aktivasi', 'extend', 'reset'])->default('extend');
            $table->date('expired_sebelum')->nullable();
            $table->date('expired_sesudah');
            $table->text('catatan')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_instansi_subscribe_logs');
    }
};
