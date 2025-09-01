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
        Schema::create('ponds', function (Blueprint $table) {
            $table->id(); // Kolom id (Primary Key, auto-increment)
            $table->string('name'); // Kolom nama kolam
            $table->string('location')->nullable(); // Kolom lokasi (boleh kosong)
            $table->decimal('area_m2', 8, 2); // Kolom luas dalam meter persegi
            $table->enum('status', ['Terisi', 'Kosong'])->default('Kosong')->after('area_m2'); // Status kolam
            $table->decimal('latitude', 10, 7)->nullable(); // GPS latitude
            $table->decimal('longitude', 10, 7)->nullable(); // GPS longitude
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ponds');
    }
};
