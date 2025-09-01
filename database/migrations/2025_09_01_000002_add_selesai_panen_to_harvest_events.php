<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('harvest_events', function (Blueprint $table) {
            if (! Schema::hasColumn('harvest_events', 'selesai_panen')) {
                // enum dengan pilihan 'yes' / 'no', default 'no'
                $table->enum('selesai_panen', ['yes', 'no'])->default('no')->after('notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('harvest_events', function (Blueprint $table) {
            if (Schema::hasColumn('harvest_events', 'selesai_panen')) {
                $table->dropColumn('selesai_panen');
            }
        });
    }
};