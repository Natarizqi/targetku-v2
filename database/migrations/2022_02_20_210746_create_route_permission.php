<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoutePermission extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('route_permission', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('keterangan');
            $table->timestamps();

            $table->unique(['name']);
        });

        Schema::create('permission_has_route_permission', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('route_permission_id');

            $table->foreign('permission_id')
                ->references('id')
                ->on('permissions')
                ->onDelete('cascade');

            $table->foreign('route_permission_id')
                ->references('id')
                ->on('route_permission')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('route_permission');
        Schema::dropIfExists('permission_has_route_permission');
    }
}
