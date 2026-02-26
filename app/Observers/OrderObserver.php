<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;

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
        // CEK: Apakah yang di-update itu kolom 'status'? Dan apakah berubah jadi 'paid'?
        if ($order->wasChanged('status') && $order->status === 'paid') {

            // 1. Cari semua user yang punya role 'admin'
            $admins = User::where('role', 'admin')->get();

            // 2. Kirim notifikasi ke masing-masing admin
            foreach ($admins as $admin) {
                Notification::make()
                    ->title('🤑 Orderan Baru Dibayar!')
                    ->body("Order #{$order->id} telah dibayar sebesar Rp " . number_format($order->total_amount, 0, ',', '.'))
                    ->success() // Warna hijau
                    ->actions([
                        Action::make('Lihat Order')
                            ->url(config('app.url') . '/admin/orders/' . $order->id . '/edit') // Link menuju halaman detail order admin
                            ->button()
                            ->markAsRead(),
                    ])
                    ->sendToDatabase($admin) // Simpan ke lonceng notifikasi (Database)
                    ->broadcast($admin);     // Munculkan Pop-up secara Real-Time (Websocket)
            }
        }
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
