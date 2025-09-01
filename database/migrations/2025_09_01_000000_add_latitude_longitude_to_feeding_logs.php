<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('feeding_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('feeding_logs', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('notes');
            }
            if (!Schema::hasColumn('feeding_logs', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('feeding_logs', function (Blueprint $table) {
            if (Schema::hasColumn('feeding_logs', 'longitude')) {
                $table->dropColumn('longitude');
            }
            if (Schema::hasColumn('feeding_logs', 'latitude')) {
                $table->dropColumn('latitude');
            }
        });
    }
};