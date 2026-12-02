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
        Schema::create('report_assignments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('report_id');
            $table->unsignedInteger('assigned_to_user_id');
            $table->unsignedInteger('assigned_by_user_id');
            $table->boolean('is_active');
            $table->timestamp('assigned_at')->useCurrent();

            $table->foreign('report_id')->references('id')->on('reports')->onDelete('restrict');
            $table->foreign('assigned_to_user_id')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('assigned_by_user_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_assignments');
    }
};
