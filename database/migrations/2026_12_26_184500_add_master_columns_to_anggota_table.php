<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            if (! Schema::hasColumn('anggota', 'jabatan_id')) {
                $table->unsignedBigInteger('jabatan_id')->nullable()->after('instansi_id');
            }
            if (! Schema::hasColumn('anggota', 'unit_kerja_id')) {
                $table->unsignedBigInteger('unit_kerja_id')->nullable()->after('jabatan_id');
            }
            if (! Schema::hasColumn('anggota', 'no_hp')) {
                $table->string('no_hp', 30)->nullable()->after('unit_kerja_id');
            }
            if (! Schema::hasColumn('anggota', 'status')) {
                $table->enum('status', ['Y', 'T'])->default('Y')->after('no_hp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['jabatan_id', 'unit_kerja_id', 'no_hp', 'status'],
                fn ($c) => Schema::hasColumn('anggota', $c)
            ));
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
