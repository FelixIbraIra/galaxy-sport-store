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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Judul Banner (misal: "Summer Sale")
            $table->string('subtitle')->nullable(); // Subjudul kecil
            $table->string('image'); // Foto Banner
            $table->string('button_text')->default('Shop Now'); // Tulisan di tombol
            $table->string('button_url')->nullable(); // Link saat tombol diklik
            $table->boolean('is_active')->default(true); // Status tayang/tidak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
