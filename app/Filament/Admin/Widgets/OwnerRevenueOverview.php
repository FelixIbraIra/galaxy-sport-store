<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class OwnerRevenueOverview extends BaseWidget
{
    // Urutan 1 = Paling Atas di Dashboard
    protected static ?int $sort = 1;

    // 🔒 PROTEKSI SANGAT KETAT: Hanya Owner yang bisa melihat kotak uang ini!
    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'owner';
    }

    protected function getStats(): array
    {
        // Status pesanan yang SAH menghasilkan uang
        $validStatuses = ['paid', 'shipped', 'on_delivery', 'completed'];

        // Total Uang Masuk (total_amount) dari pesanan yang sah
        $totalRevenue = Order::whereIn('status', $validStatuses)->sum('total_amount');

        // Jumlah Transaksi Sukses
        $totalOrders = Order::whereIn('status', $validStatuses)->count();

        // Total Fisik Barang yang Terjual
        $totalProductsSold = OrderItem::whereHas('order', function ($query) use ($validStatuses) {
            $query->whereIn('status', $validStatuses);
        })->sum('quantity');

        return [
            Stat::make('Total Pendapatan (All Time)', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Seluruh uang masuk beserta ongkir')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Pesanan Sukses', $totalOrders . ' Transaksi')
                ->description('Pesanan yang sudah dibayar/selesai')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('Total Produk Terjual', $totalProductsSold . ' Pcs')
                ->description('Jumlah fisik barang yang keluar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning'),
        ];
    }
}