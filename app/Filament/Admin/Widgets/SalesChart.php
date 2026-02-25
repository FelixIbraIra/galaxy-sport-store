<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB; // Wajib ditambahkan untuk memanggil syntax SQL Raw

class SalesChart extends ChartWidget
{
    protected static ?string $heading = 'Tren Penjualan (30 Hari Terakhir)';
    protected static ?int $sort = 2;
    
    // Matikan auto-refresh (Polling) agar server bernapas lega
    protected static ?string $pollingInterval = null; 
    
    // Hanya Owner yang bisa melihat
    public static function canView(): bool
    {
        return Auth::user()->role === 'owner';
    }

    protected function getData(): array
    {
        // 1. Tentukan batas rentang waktu (30 hari terakhir sampai hari ini)
        $startDate = Carbon::now()->subDays(29)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        // 2. THE MAGIC: Ambil SEMUA data dalam 1x Query saja!
        // selectRaw & groupBy akan menjumlahkan total_amount per tanggal.
        // pluck() akan mengubahnya menjadi array format: ['2026-02-20' => 150000, '2026-02-21' => 300000]
        $salesData = Order::selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->where('status', 'paid')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->pluck('total', 'date');

        $data = [];
        $labels = [];

        // 3. Looping ini HANYA berjalan di memori PHP (sangat cepat), BUKAN menembak database
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->format('Y-m-d'); // Format penanda (kunci array)
            
            $labels[] = $date->format('d M'); // Label teks di bawah grafik (misal: 24 Feb)
            
            // Cek apakah di tanggal tersebut ada data penjualan dari database.
            // Jika ada, masukkan nominalnya. Jika tidak ada penjualan di hari itu, isi dengan angka 0.
            $data[] = $salesData->has($dateString) ? $salesData[$dateString] : 0;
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