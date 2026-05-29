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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_item_id')->constrained()->cascadeOnDelete();
            $table->string('client_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->dateTime('fitting_at');
            $table->boolean('delivery_needed')->default(true);
            $table->string('delivery_address')->nullable();
            $table->string('courier_window')->nullable();
            $table->text('comment')->nullable();
            $table->string('status')->default('new');
            $table->timestamps();

            $table->index(['rental_item_id', 'fitting_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
