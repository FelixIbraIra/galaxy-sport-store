<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Filament\Widgets\Concerns\InteractsWithPageFilters; 

class OwnerRevenueOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = null; 

    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'owner';
    }

    protected function getStats(): array
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;
        $validStatuses = ['paid', 'shipped', 'on_delivery', 'completed'];

        $orderQuery = Order::whereIn('status', $validStatuses);
        if ($startDate) $orderQuery->whereDate('created_at', '>=', $startDate);
        if ($endDate) $orderQuery->whereDate('created_at', '<=', $endDate);

        $itemQuery = OrderItem::whereHas('order', function ($query) use ($validStatuses, $startDate, $endDate) {
            $query->whereIn('status', $validStatuses);
            if ($startDate) $query->whereDate('created_at', '>=', $startDate);
            if ($endDate) $query->whereDate('created_at', '<=', $endDate);
        });

        return [
            Stat::make('Total Pendapatan', 'Rp ' . number_format($orderQuery->sum('total_amount'), 0, ',', '.'))
                ->description('Pendapatan di rentang waktu ini')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Pesanan Sukses', $orderQuery->count() . ' Transaksi')
                ->description('Transaksi di rentang waktu ini')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),

            Stat::make('Total Produk Terjual', $itemQuery->sum('quantity') . ' Pcs')
                ->description('Produk keluar di rentang waktu ini')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning'),
        ];
    }
}