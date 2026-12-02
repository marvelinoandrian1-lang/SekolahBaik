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
        Schema::create('items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('room_id');
            $table->unsignedInteger('category_id');
            $table->string('inventory_code', 50)->unique();
            $table->string('name', 100);
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->text('specification')->nullable();
            $table->string('serial_number', 100)->nullable();
            $table->date('received_date')->nullable();
            $table->decimal('purchase_price', 15, 2)->nullable();
            $table->enum('condition', ['baik', 'rusak_ringan', 'rusak_berat']);
            $table->string('photo_url', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('restrict');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
