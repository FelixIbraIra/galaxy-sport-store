<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users (akun login)
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            
            // Data spesifik kurir
            $table->string('phone_number');
            $table->string('vehicle_plate'); // Plat Nomor Motor/Mobil
            $table->string('coverage_district'); // Daerah Operasi (Kecamatan)
            $table->string('photo')->nullable(); // Foto Wajah/KTP Kurir
            $table->boolean('is_active')->default(true); // Status Kurir (Aktif/Libur)
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};