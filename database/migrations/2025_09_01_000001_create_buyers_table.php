<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('buyers')) {
            Schema::create('buyers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone')->nullable();
                $table->string('address')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('harvest_sales', function (Blueprint $table) {
            if (!Schema::hasColumn('harvest_sales', 'species')) {
                $table->string('species')->nullable()->after('buyer_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('harvest_sales', function (Blueprint $table) {
            if (Schema::hasColumn('harvest_sales', 'species')) {
                $table->dropColumn('species');
            }
        });

        Schema::dropIfExists('buyers');
    }
};