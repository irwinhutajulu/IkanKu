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
        Schema::create('feed_purchase_details', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel 'feed_purchases'
            $table->foreignId('purchase_id')->constrained('feed_purchases')->onDelete('cascade');
            // Menghubungkan ke tabel 'feed_types'
            $table->foreignId('feed_type_id')->constrained('feed_types')->onDelete('restrict');
            $table->integer('quantity_bags');
            $table->decimal('price_per_bag', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_purchase_details');
    }
};
