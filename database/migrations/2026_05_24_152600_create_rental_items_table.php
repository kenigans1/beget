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
        Schema::create('rental_items', function (Blueprint $table) {
            $table->id();
            $table->string('brand');
            $table->string('name');
            $table->string('category');
            $table->string('size');
            $table->string('color');
            $table->unsignedInteger('retail_price');
            $table->unsignedInteger('rental_price');
            $table->unsignedTinyInteger('deposit_percent')->default(20);
            $table->unsignedTinyInteger('rental_days')->default(3);
            $table->text('description');
            $table->json('features');
            $table->string('accent_color')->default('#b08d57');
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_items');
    }
};
