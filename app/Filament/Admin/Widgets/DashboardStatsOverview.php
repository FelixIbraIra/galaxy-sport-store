<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache; // 👈 PENTING: Import Cache
use Carbon\Carbon;

use App\Filament\Admin\Resources\Orders\OrderResource;
use App\Filament\Admin\Resources\CategoryResource;
use App\Filament\Admin\Resources\UserResource;  
use App\Filament\Admin\Resources\ProductVariantResource;
use App\Models\Category;

class DashboardStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    // Set polling interval agar tidak refresh terlalu sering (misal tiap 15 detik)
    protected static ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        $user = Auth::user();

        // KONTEN UNTUK OWNER (Optimized with Cache)
        if ($user->role === 'owner') {

            // Hitung Omzet (Disimpan dalam Cache selama 5 menit)
            // Jadi database gak perlu hitung ulang terus menerus.
            $omzet = Cache::remember('dashboard_omzet', 300, function () {
                return Order::where('status', 'paid')
                    ->whereMonth('created_at', Carbon::now()->month)
                    ->sum('total_amount');
            });

            // Hitung Total Transaksi
            $transaksi = Cache::remember('dashboard_trx', 300, function () {
                return Order::where('status', 'paid')->count();
            });

            // Hitung Customer
            $customer = Cache::remember('dashboard_cust', 300, function () {
                return User::where('role', 'buyer')->count();
            });

            return [
                Stat::make('Total Omzet (Bulan Ini)', 'Rp ' . number_format($omzet, 0, ',', '.'))
                    ->description('Pemasukan (Cached)')
                    ->descriptionIcon('heroicon-m-banknotes')
                    ->color('success')
                    ->chart([7, 10, 15, 30, 10, 25, 40]),

                Stat::make('Total Transaksi', $transaksi)
                    ->description('Order berhasil dibayar')
                    ->descriptionIcon('heroicon-m-shopping-bag')
                    ->color('primary'),

                Stat::make('Total Customer', $customer)
                    ->description('Pelanggan terdaftar')
                    ->color('info'),
            ];
        }

        // KONTEN UNTUK STOCK (Fokus: BARANG - Realtime penting disini)
        if ($user->role === 'stock') {
            return [
                Stat::make('Total Produk', Product::count())
                    ->description('SKU aktif')
                    ->descriptionIcon('heroicon-m-cube')
                    ->url(CategoryResource::getUrl('index')),

                Stat::make('Stok Menipis (<5)', ProductVariant::where('stock', '<=', 5)->count())
                    ->description('Segera restock!')
                    ->descriptionIcon('heroicon-m-exclamation-triangle')
                    ->color('danger')
                    ->url(ProductVariantResource::getUrl('index', ['filters' => '{"stock":["<=5"]}'])),

                Stat::make('Produk Baru', Product::whereMonth('created_at', Carbon::now()->month)->count())
                    ->description('Ditambahkan bulan ini')
                    ->descriptionIcon('heroicon-m-plus-circle')
                    ->color('success')
                    ->url(CategoryResource::getUrl('index')),
            ];
        }

        // KONTEN UNTUK ADMIN (Realtime penting buat operasional)
        if ($user->role === 'admin') {
            return [
                Stat::make('Order Pending', Order::where('status', 'pending')->count())
                    ->description('Menunggu pembayaran')
                    ->descriptionIcon('heroicon-m-clock')
                    ->color('warning')
                    ->url(OrderResource::getUrl('index')), 

                Stat::make('Siap Dikirim (Paid)', Order::where('status', 'paid')->count())
                    ->description('Segera proses!')
                    ->descriptionIcon('heroicon-m-truck')
                    ->color('danger')
                    ->url(OrderResource::getUrl('index')),
                
                Stat::make('Sedang Dikirim', Order::where('status', 'on_delivery')->count())
                    ->description('Dalam perjalanan ke pelanggan')
                    ->descriptionIcon('heroicon-m-map')
                    ->color('success')
                    ->url(OrderResource::getUrl('index')),
                
                Stat::make('Batal / Expired', Order::where('status', 'cancelled')->count())
                    ->description('Order dibatalkan')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color('gray')
                    ->url(OrderResource::getUrl('index')),
            ];
        }

        return [];
    }
}
