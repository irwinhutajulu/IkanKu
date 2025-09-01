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
        Schema::create('harvest_events', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke siklus yang dipanen
            $table->foreignId('cycle_id')->constrained('cultivation_cycles')->onDelete('cascade');
            // Menghubungkan ke supervisor yang mencatat
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->date('event_date');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvest_events');
    }
};
