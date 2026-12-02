<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('building_id');
            $table->unsignedInteger('rayon_id')->nullable();
            $table->unsignedInteger('pj_user_id')->nullable();
            $table->string('name', 100);
            $table->text('description')->nullable();

            $table->foreign('building_id')->references('id')->on('buildings')->onDelete('restrict');
            $table->foreign('rayon_id')->references('id')->on('rayons')->onDelete('restrict');
            $table->foreign('pj_user_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
