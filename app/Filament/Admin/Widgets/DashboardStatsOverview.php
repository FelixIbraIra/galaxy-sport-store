<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

use App\Filament\Admin\Resources\Orders\OrderResource;
use App\Filament\Admin\Resources\CategoryResource;
use App\Filament\Admin\Resources\ProductVariantResource;

class DashboardStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = null;
    public static function canView(): bool
    {
        // Hanya Admin dan Stock yang melihat widget lama ini
        return Auth::check() && in_array(Auth::user()->role, ['admin', 'stock']);
    }

    protected function getStats(): array
    {
        $user = Auth::user();

        // 1. Tangkap nilai filter kalender dari halaman Dashboard
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        // 2. Buat nama Cache unik agar menyesuaikan kalender
        $cacheKeySuffix = ($startDate ?? 'all') . '_' . ($endDate ?? 'all');

        // // KONTEN UNTUK OWNER (Optimasi Tanpa Cache Dinamis)
        // if ($user->role === 'owner') {

        //     // Kita langsung Query ke database. SQL bawaan ini sangat cepat (hitungan milidetik).
        //     // Tidak perlu dibungkus Cache::remember agar Livewire tidak nyangkut saat filter diubah.

        //     // 1. Hitung Omzet
        //     $queryOmzet = Order::where('status', 'paid');
        //     if ($startDate) $queryOmzet->whereDate('created_at', '>=', $startDate);
        //     if ($endDate) $queryOmzet->whereDate('created_at', '<=', $endDate);
        //     if (!$startDate && !$endDate) $queryOmzet->whereMonth('created_at', Carbon::now()->month);
        //     $omzet = $queryOmzet->sum('total_amount');

        //     // 2. Hitung Transaksi
        //     $queryTrx = Order::where('status', 'paid');
        //     if ($startDate) $queryTrx->whereDate('created_at', '>=', $startDate);
        //     if ($endDate) $queryTrx->whereDate('created_at', '<=', $endDate);
        //     $transaksi = $queryTrx->count();

        //     // 3. Hitung Customer
        //     $queryCust = User::where('role', 'buyer');
        //     if ($startDate) $queryCust->whereDate('created_at', '>=', $startDate);
        //     if ($endDate) $queryCust->whereDate('created_at', '<=', $endDate);
        //     $customer = $queryCust->count();

        //     return [
        //         Stat::make('Total Omzet (Bulan Ini)', 'Rp ' . number_format($omzet, 0, ',', '.'))
        //             ->description($startDate || $endDate ? 'Pendapatan (Difilter)' : 'Pemasukan Real-time')
        //             ->descriptionIcon('heroicon-m-banknotes')
        //             ->color('success')
        //             ->chart([7, 10, 15, 30, 10, 25, 40]),

        //         Stat::make('Total Transaksi', $transaksi)
        //             ->description('Order berhasil dibayar')
        //             ->descriptionIcon('heroicon-m-shopping-bag')
        //             ->color('primary'),

        //         Stat::make('Total Customer', $customer)
        //             ->description('Pelanggan terdaftar')
        //             ->color('info'),
        //     ];
        // }

        // ==========================================
        // KONTEN UNTUK STOCK
        // ==========================================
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

                Stat::make('Produk Baru', function() use ($startDate, $endDate) {
                    $query = Product::query();
                    if ($startDate) $query->whereDate('created_at', '>=', $startDate);
                    if ($endDate) $query->whereDate('created_at', '<=', $endDate);
                    if (!$startDate && !$endDate) $query->whereMonth('created_at', Carbon::now()->month);
                    return $query->count();
                })
                ->description($startDate || $endDate ? 'Ditambahkan sesuai tanggal' : 'Ditambahkan bulan ini')
                ->descriptionIcon('heroicon-m-plus-circle')
                ->color('success')
                ->url(CategoryResource::getUrl('index')),
            ];
        }

        // ==========================================
        // KONTEN UNTUK ADMIN (UI Dikembalikan!)
        // ==========================================
        if ($user->role === 'admin') {
            
            $filterOrderQuery = function ($status) use ($startDate, $endDate) {
                $query = Order::where('status', $status);
                if ($startDate) $query->whereDate('created_at', '>=', $startDate);
                if ($endDate) $query->whereDate('created_at', '<=', $endDate);
                return $query->count();
            };

            return [
                Stat::make('Order Pending', $filterOrderQuery('pending'))
                    ->description('Menunggu pembayaran')
                    ->descriptionIcon('heroicon-m-clock')
                    ->color('warning')
                    ->url(OrderResource::getUrl('index')), 

                Stat::make('Siap Dikirim (Paid)', $filterOrderQuery('paid'))
                    ->description('Segera proses!')
                    ->descriptionIcon('heroicon-m-truck')
                    ->color('danger')
                    ->url(OrderResource::getUrl('index')),

                Stat::make('Pesanan Sukses (Completed)', $filterOrderQuery('completed'))
                    ->description('Telah diterima pelanggan')
                    ->descriptionIcon('heroicon-m-truck')
                    ->color('success')
                    ->url(OrderResource::getUrl('index')),
                
                Stat::make('Sedang Dikirim', $filterOrderQuery('on_delivery'))
                    ->description('Dalam perjalanan ke pelanggan')
                    ->descriptionIcon('heroicon-m-map')
                    ->color('success')
                    ->url(OrderResource::getUrl('index')),
                
                Stat::make('Batal / Expired', $filterOrderQuery('cancelled'))
                    ->description('Order dibatalkan')
                    ->descriptionIcon('heroicon-m-x-circle')
                    ->color('gray')
                    ->url(OrderResource::getUrl('index')),
            ];
        }

        return [];
    }
}