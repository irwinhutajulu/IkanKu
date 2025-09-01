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
        Schema::create('stock_consumption_log', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke kejadian pemberian pakan
            $table->foreignId('feeding_log_id')->constrained('feeding_logs')->onDelete('cascade');
            // Menghubungkan ke batch stok pakan yang digunakan
            $table->foreignId('feed_stock_id')->constrained('feed_stock')->onDelete('restrict');
            $table->decimal('quantity_consumed_kg', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_consumption_log');
    }
};
