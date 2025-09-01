<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah semua entry role menjadi 'Admin'
        DB::table('users')->update(['role' => 'Admin']);
    }

    public function down(): void
    {
        // Tidak bisa mengembalikan data role sebelumnya
    }
};