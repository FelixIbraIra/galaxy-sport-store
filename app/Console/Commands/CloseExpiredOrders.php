<?php

namespace App\Console\Commands;
//sebelum dihapus

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;

class CloseExpiredOrders extends Command
{
    /**
     * Nama perintah yang nanti diketik di terminal.
     */
    protected $signature = 'app:close-expired-orders';

    /**
     * Penjelasan perintah.
     */
    protected $description = 'Membatalkan order pending yang sudah kadaluwarsa (lebih dari 24 jam)';

    /**
     * Logika Robot.
     */
    public function handle()
    {
        // 1. Tentukan batas waktu (24 jam yang lalu dari sekarang)
        // Kamu bisa ganti subHours(24) jadi subMinutes(1) kalau mau tes cepat
        $expiredTime = Carbon::now()->subHours(24);

        // 2. Cari Order yang 'pending' DAN dibuat sebelum batas waktu
        $expiredOrders = Order::where('status', 'pending')
                              ->where('created_at', '<', $expiredTime)
                              ->get();

        $count = 0;

        foreach ($expiredOrders as $order) {
            // 3. Ubah status jadi 'cancelled'
            // INI AKAN MEMICU OBSERVER UNTUK MENGEMBALIKAN STOK OTOMATIS
            $order->update(['status' => 'cancelled']);
            $count++;
        }

        $this->info("Berhasil membatalkan {$count} order kadaluwarsa. Stok telah dikembalikan.");
    }
}