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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->text('address_snapshot');
            // TAMBAHAN
            $table->unsignedBigInteger('shipping_cost'); // Biaya ongkir
            $table->unsignedBigInteger('subtotal');      // Total harga barang saja

            $table->unsignedBigInteger('total_amount');

            $table->enum('status', [
                'pending',
                'paid',
                'on_delivery',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
