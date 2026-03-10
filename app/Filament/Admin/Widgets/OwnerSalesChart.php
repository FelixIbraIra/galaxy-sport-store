<?php

namespace App\Filament\Admin\Widgets; // Sudah pakai folder Admin

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OwnerSalesChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Pendapatan (30 Hari Terakhir)';
    protected static ?int $sort = 2; // Tampil di bawah kotak angka
    protected static ?string $pollingInterval = null; // Matikan auto-refresh biar ringan

    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'owner';
    }

    protected function getData(): array
    {
        $validStatuses = ['paid', 'shipped', 'on_delivery', 'completed'];
        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // Ambil data dari database dalam 1x Query yang efisien
        $salesData = Order::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->whereIn('status', $validStatuses)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->pluck('total', 'date');

        $data = [];
        $labels = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->format('Y-m-d');
            $labels[] = $date->format('d M');
            $data[] = $salesData->has($dateString) ? $salesData[$dateString] : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $data,
                    'borderColor' => '#10b981', // Warna Hijau Elegan
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}