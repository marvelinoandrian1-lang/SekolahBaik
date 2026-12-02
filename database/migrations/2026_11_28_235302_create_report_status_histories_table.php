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
        Schema::create('report_status_histories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('report_id');
            $table->unsignedInteger('changed_by_user_id');
            $table->enum('old_status', ['baru', 'diproses', 'selesai', 'ditolak'])->nullable();
            $table->enum('new_status', ['baru', 'diproses', 'selesai', 'ditolak']);
            $table->text('note')->nullable();
            $table->timestamp('changed_at')->useCurrent();

            $table->foreign('report_id')->references('id')->on('reports')->onDelete('restrict');
            $table->foreign('changed_by_user_id')->references('id')->on('users')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_status_histories');
    }
};
