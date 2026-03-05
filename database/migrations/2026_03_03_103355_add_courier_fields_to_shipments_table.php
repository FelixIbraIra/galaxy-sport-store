<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            // Relasi ke tabel users (akun kurir)
            $table->foreignId('courier_id')->nullable()->after('delivered_at')->constrained('users')->nullOnDelete();
            
            // Tempat menyimpan path foto bukti pengiriman
            $table->string('proof_of_delivery')->nullable()->after('courier_id');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropForeign(['courier_id']);
            $table->dropColumn(['courier_id', 'proof_of_delivery']);
        });
    }
};