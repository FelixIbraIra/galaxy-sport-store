<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SalesChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Penjualan (30 Hari Terakhir)';
    protected static ?int $sort = 2;
    
    // 🔥 PENTING: Widget ini CUMA BOLEH MUNCUL kalau yang login OWNER
    public static function canView(): bool
    {
        return Auth::user()->role === 'owner';
    }

    protected function getData(): array
    {
        // Kita hitung data 30 hari terakhir secara manual
        $data = [];
        $labels = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('d M'); // Label Tanggal (misal: 15 Feb)
            
            // Hitung total uang status 'paid' di tanggal tersebut
            $data[] = Order::whereDate('created_at', $date->format('Y-m-d'))
                        ->where('status', 'paid')
                        ->sum('total_amount');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pendapatan (Rp)',
                    'data' => $data,
                    'borderColor' => '#FFD700', // Warna Emas Galaxy
                    'backgroundColor' => 'rgba(255, 215, 0, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Grafik Garis
    }
}