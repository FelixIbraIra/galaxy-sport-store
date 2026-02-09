<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\ProductVariant;
class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // LOGIKA RESTOCK (Pengembalian Stok)
        // Kita cek jika status berubah dari APAPUN menjadi 'cancelled'
        // if ($order->isDirty('status') && $order->status === 'cancelled') {
            
        //     // Kita kembalikan stok untuk setiap item dalam order tersebut
        //     foreach ($order->items as $item) {
        //         $variant = ProductVariant::find($item->product_variant_id);
                
        //         if ($variant) {
        //             // Gunakan increment untuk menambah stok kembali
        //             $variant->increment('stock', $item->quantity);
        //         }
        //     }
        // }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
