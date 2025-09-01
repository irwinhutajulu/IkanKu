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
        Schema::create('cycle_details', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel 'cultivation_cycles'
            $table->foreignId('cycle_id')->constrained('cultivation_cycles')->onDelete('cascade');
            $table->string('fish_name');
            $table->string('base_size_cm', 20); // Sudah string sesuai perubahan
            $table->decimal('seed_price_per_pcs', 10, 2);
            $table->integer('quantity');
            $table->decimal('total_seed_cost', 15, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cycle_details');
    }
};
