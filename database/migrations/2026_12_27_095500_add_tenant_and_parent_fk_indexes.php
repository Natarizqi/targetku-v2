<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_manajemen', function (Blueprint $table): void {
            $table->index('instansi_id', 'idx_data_manajemen_instansi_id');
        });

        Schema::table('program_kerja_pekerjaan', function (Blueprint $table): void {
            $table->index('program_kerja_id', 'idx_pk_pekerjaan_program_kerja_id');
        });

        Schema::table('program_kerja_pekerjaan_dokumen', function (Blueprint $table): void {
            $table->index('pekerjaan_id', 'idx_pk_dokumen_pekerjaan_id');
        });

        Schema::table('program_kerja_biaya', function (Blueprint $table): void {
            $table->index('program_kerja_id', 'idx_pk_biaya_program_kerja_id');
        });

        Schema::table('master_nama_kpi', function (Blueprint $table): void {
            $table->index('area_kinerja_utama_id', 'idx_master_nama_kpi_area_id');
        });

        Schema::table('forum_komentar', function (Blueprint $table): void {
            $table->index('forum_id', 'idx_forum_komentar_forum_id');
        });
    }

    public function down(): void
    {
        Schema::table('data_manajemen', function (Blueprint $table): void {
            $table->dropIndex('idx_data_manajemen_instansi_id');
        });

        Schema::table('program_kerja_pekerjaan', function (Blueprint $table): void {
            $table->dropIndex('idx_pk_pekerjaan_program_kerja_id');
        });

        Schema::table('program_kerja_pekerjaan_dokumen', function (Blueprint $table): void {
            $table->dropIndex('idx_pk_dokumen_pekerjaan_id');
        });

        Schema::table('program_kerja_biaya', function (Blueprint $table): void {
            $table->dropIndex('idx_pk_biaya_program_kerja_id');
        });

        Schema::table('master_nama_kpi', function (Blueprint $table): void {
            $table->dropIndex('idx_master_nama_kpi_area_id');
        });

        Schema::table('forum_komentar', function (Blueprint $table): void {
            $table->dropIndex('idx_forum_komentar_forum_id');
        });
    }
};
