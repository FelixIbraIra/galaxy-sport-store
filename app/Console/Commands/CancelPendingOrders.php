<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CancelPendingOrders extends Command
{
    // Nama perintah yang akan dipanggil di terminal/schedule
    protected $signature = 'orders:cancel-pending';

    // Deskripsi perintah
    protected $description = 'Membatalkan pesanan yang pending lebih dari 24 jam dan mengembalikan stok.';

    public function handle()
    {
        // Cari semua order berstatus 'pending' yang umurnya sudah lebih dari 24 jam
        $expiredOrders = Order::with('items')
            ->where('status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subHours(24))
            ->get();

        if ($expiredOrders->isEmpty()) {
            $this->info('Tidak ada pesanan pending yang kedaluwarsa.');
            return;
        }

        $count = 0;

        foreach ($expiredOrders as $order) {
            // Ubah status UI menjadi cancelled
            $order->update(['status' => 'cancelled']);

            // 🔥 LOGIKA FLAG ATOMIC (Adaptasi dari Webhook) 🔥
            $affected = DB::table('orders')
                ->where('id', $order->id)
                ->where('is_stock_restored', false)
                ->update(['is_stock_restored' => true]);

            // Jika berhasil mengunci (berarti Webhook belum memproses ini)
            if ($affected > 0) {
                foreach ($order->items as $item) {
                    ProductVariant::where('id', $item->product_variant_id)
                        ->increment('stock', $item->quantity);
                }
                $count++;
            }
        }

        $this->info("Berhasil membatalkan {$count} pesanan dan mengembalikan stoknya.");
    }
}