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
        Schema::create('harvest_sales', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke acara panen
            $table->foreignId('harvest_event_id')->constrained('harvest_events')->onDelete('cascade');
            // Menghubungkan ke pembeli
            $table->foreignId('buyer_id')->constrained('buyers')->onDelete('restrict');
            $table->enum('fish_grade', ['Daging', 'Galon', 'Bibit']);
            $table->decimal('weight_kg', 10, 2);
            $table->decimal('price_per_kg', 15, 2);
            $table->decimal('subtotal_revenue', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvest_sales');
    }
};
