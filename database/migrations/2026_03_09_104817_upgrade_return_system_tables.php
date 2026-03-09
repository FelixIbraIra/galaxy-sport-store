<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Ubah kolom proof_file agar bisa menampung banyak nama file (Array/JSON)
        Schema::table('order_returns', function (Blueprint $table) {
            $table->text('proof_file')->change(); 
        });

        // 2. Buat tabel baru: Detail Item yang diretur (Agar bisa pilih sebagian)
        Schema::create('order_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_return_id')->constrained('order_returns')->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete(); // Merujuk ke barang spesifik di pesanan
            $table->integer('quantity'); // Jumlah pcs yang diretur
            $table->timestamps();
        });

        // 3. Buat tabel baru: Gudang Barang Rusak (Sesuai permintaan mentor)
        Schema::create('defect_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->foreignId('order_return_id')->nullable()->constrained('order_returns')->nullOnDelete();
            $table->integer('quantity');
            $table->text('reason')->nullable(); // Penjelasan kerusakan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('defect_products');
        Schema::dropIfExists('order_return_items');
        
        Schema::table('order_returns', function (Blueprint $table) {
            $table->string('proof_file', 255)->change();
        });
    }
};