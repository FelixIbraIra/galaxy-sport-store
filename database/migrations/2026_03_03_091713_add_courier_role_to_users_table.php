<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan 'courier' ke dalam daftar ENUM dengan aman
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('buyer', 'admin', 'stock', 'owner', 'courier') DEFAULT 'buyer'");
    }

    public function down(): void
    {
        // Mengembalikan ke semula (jika di-rollback)
        DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('buyer', 'admin', 'stock', 'owner') DEFAULT 'buyer'");
    }
};