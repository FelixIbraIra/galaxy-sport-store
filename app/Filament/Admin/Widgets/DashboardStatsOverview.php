<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardStatsOverview extends BaseWidget
{
    // Mengatur urutan agar widget ini muncul paling atas
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $user = Auth::user();

        // KONTEN UNTUK OWNER (Fokus: DUIT & BISNIS)
        if ($user->role === 'owner') {
            return [
                Stat::make('Total Omzet (Bulan Ini)', 'Rp ' . number_format(Order::where('status', 'paid')->whereMonth('created_at', Carbon::now()->month)->sum('total_amount'), 0, ',', '.'))
                    ->description('Pemasukan bersih')
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->color('success')
                    ->chart([7, 10, 15, 30, 10, 25, 40]), // Hiasan grafik kecil

                Stat::make('Total Transaksi', Order::where('status', 'paid')->count())
                    ->description('Order berhasil dibayar')
                    ->descriptionIcon('heroicon-m-shopping-bag')
                    ->color('primary'),
                
                Stat::make('Total Customer', User::where('role', 'buyer')->count())
                    ->description('Pelanggan terdaftar')
                    ->color('info'),
            ];
        }

        // KONTEN UNTUK STOCK / GUDANG (Fokus: BARANG)
        if ($user->role === 'stock') {
            return [
                Stat::make('Total Produk', Product::count())
                    ->description('SKU aktif di sistem')
                    ->descriptionIcon('heroicon-m-cube'),

                Stat::make('Stok Menipis (<5)', ProductVariant::where('stock', '<=', 5)->count())
                    ->description('Segera restock!')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color('danger'), // Merah biar panik dikit hehe

                Stat::make('Produk Baru (Bulan Ini)', Product::whereMonth('created_at', Carbon::now()->month)->count())
                    ->description('Item baru ditambahkan')
                    ->color('success'),
            ];
        }

        // KONTEN UNTUK ADMIN (Fokus: KERJAAN / ORDERAN)
        if ($user->role === 'admin') {
            return [
                Stat::make('Order Pending', Order::where('status', 'pending')->count())
                    ->description('Menunggu pembayaran')
                    ->descriptionIcon('heroicon-m-clock')
                    ->color('warning'), // Kuning

                Stat::make('Siap Dikirim (Paid)', Order::where('status', 'paid')->count())
                    ->description('Segera proses packing!')
                    ->descriptionIcon('heroicon-m-truck')
                    ->color('danger'), // Merah biar admin gercep
                
                Stat::make('Sedang Dikirim', Order::where('status', 'on_delivery')->count())
                    ->description('Dalam perjalanan kurir')
                    ->color('success'),

                Stat::make('Cancelled', Order::where('status', 'cancelled')->count())
                    ->description('Pesanan dibatalkan')
                    ->color('danger'),
            ];
        }

        return [];
    }
}