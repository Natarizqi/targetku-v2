<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSistemParameterTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sistem_parameter', function (Blueprint $table) {
            $table->id();
            $table->string('nama_parameter');
            $table->string('kategori_parameter');
            $table->text('isi');
            $table->timestamps();
        });

        DB::table('sistem_parameter')->insert(
        [
            [
                'nama_parameter' => 'logo_sidebar',
                'kategori_parameter' => 'tampilan',
                'isi' => ''
            ],
            [
                'nama_parameter' => 'logo_menu_manajemen',
                'kategori_parameter' => 'tampilan',
                'isi' => ''
            ],
            [
                'nama_parameter' => 'logo_login_page',
                'kategori_parameter' => 'tampilan',
                'isi' => ''
            ],
            [
                'nama_parameter' => 'favicon',
                'kategori_parameter' => 'tampilan',
                'isi' => ''
            ],
            [
                'nama_parameter' => 'logo_aplikasi',
                'kategori_parameter' => 'tampilan',
                'isi' => ''
            ],
            [
                'nama_parameter' => 'background_sertifikat',
                'kategori_parameter' => 'sertifikat',
                'isi' => ''
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sistem_parameter');
    }
}
