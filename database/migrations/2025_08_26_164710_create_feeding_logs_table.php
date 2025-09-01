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
        Schema::create('feeding_logs', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke siklus
            $table->foreignId('cycle_id')->constrained('cultivation_cycles')->onDelete('cascade');
            // Menghubungkan ke pengguna yang mencatat
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->dateTime('log_time');
            $table->decimal('total_quantity_kg', 10, 2);
            $table->text('notes')->nullable();
            $table->decimal('latitude', 10, 7)->nullable(); // GPS latitude
            $table->decimal('longitude', 10, 7)->nullable(); // GPS longitude
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feeding_logs');
    }
};
