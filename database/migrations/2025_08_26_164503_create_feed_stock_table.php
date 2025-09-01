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
        Schema::create('feed_stock', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke detail pembelian spesifik
            $table->foreignId('purchase_detail_id')->constrained('feed_purchase_details')->onDelete('cascade');
            // Menghubungkan ke jenis pakan
            $table->foreignId('feed_type_id')->constrained('feed_types')->onDelete('restrict');
            $table->decimal('initial_quantity_kg', 10, 2);
            $table->decimal('current_quantity_kg', 10, 2);
            $table->date('entry_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_stock');
    }
};
