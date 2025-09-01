<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tambah kolom baru
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_tmp')->default('Pegawai');
        });

        // Copy data lama ke kolom baru (mapping jika perlu)
        DB::table('users')->update(['role_tmp' => DB::raw('role')]);

        // Hapus kolom lama
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        // Rename kolom baru ke role
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_tmp', 'role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse: buat kolom lama, copy data, hapus kolom baru, rename
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_old')->default('user');
        });

        DB::table('users')->update(['role_old' => DB::raw('role')]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_old', 'role');
        });
    }
};