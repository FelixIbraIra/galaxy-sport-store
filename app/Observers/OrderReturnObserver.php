<?php

namespace App\Observers;

use App\Models\OrderReturn;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
class OrderReturnObserver
{
    /**
     * Handle the OrderReturn "created" event.
     */
    public function created(OrderReturn $orderReturn): void
    {
        // 1. Cari semua user yang punya role 'admin'
        $admins = User::where('role', 'admin')->get();

        // 2. Kirim notifikasi peringatan (Warning/Kuning) ke masing-masing admin
        foreach ($admins as $admin) {
            Notification::make()
                ->title('⚠️ Pengajuan Retur Baru!')
                ->body("Pembeli {$orderReturn->user->name} mengajukan retur untuk Order #{$orderReturn->order_id}.")
                ->warning() // Warna kuning/oranye
                ->actions([
                    Action::make('Lihat Retur')
                        // Link menuju halaman detail retur admin (sesuai format URL Filament-mu)
                        ->url(config('app.url') . '/admin/order-returns/' . $orderReturn->id . '/edit')
                        ->button()
                        ->markAsRead(),
                ])
                ->sendToDatabase($admin)
                ->broadcast($admin);
        }
    }

    /**
     * Handle the OrderReturn "updated" event.
     */
    public function updated(OrderReturn $orderReturn): void
    {
        //
    }

    /**
     * Handle the OrderReturn "deleted" event.
     */
    public function deleted(OrderReturn $orderReturn): void
    {
        //
    }

    /**
     * Handle the OrderReturn "restored" event.
     */
    public function restored(OrderReturn $orderReturn): void
    {
        //
    }

    /**
     * Handle the OrderReturn "force deleted" event.
     */
    public function forceDeleted(OrderReturn $orderReturn): void
    {
        //
    }
}
