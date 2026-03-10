<?php

namespace App\Filament\Admin\Widgets;

use App\Models\OrderItem;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class OwnerCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Top 5 Kategori Terbaik';
    protected static ?int $sort = 3;
    protected static ?string $pollingInterval = null;

    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'owner';
    }

    // 🔥 FITUR AJAIB: Dropdown filter khusus untuk widget ini saja
    protected function getFilters(): ?array
    {
        return [
            'revenue' => 'Berdasarkan Pendapatan (Rp)',
            'qty' => 'Berdasarkan Jumlah Terjual (Pcs)',
        ];
    }

    protected function getData(): array
    {
        // Cek filter apa yang sedang dipilih Owner (default: revenue)
        $activeFilter = $this->filter ?? 'revenue';
        $validStatuses = ['paid', 'shipped', 'on_delivery', 'completed'];

        // Ambil data item pesanan berserta kategori produknya
        $orderItems = OrderItem::with(['productVariant.product.categories'])
            ->whereHas('order', function ($query) use ($validStatuses) {
                $query->whereIn('status', $validStatuses);
            })
            ->get();

        $categoryData = [];

        // Hitung manual di memory (Cepat & Menghindari Double Counting SQL)
        foreach ($orderItems as $item) {
            $categories = $item->productVariant->product->categories ?? [];
            
            // Perhatian: Pendapatan kategori dihitung dari harga barang asli, bukan dari total_amount (yang ada ongkirnya)
            $revenue = $item->quantity * $item->price;
            $qty = $item->quantity;

            foreach ($categories as $category) {
                if (!isset($categoryData[$category->name])) {
                    $categoryData[$category->name] = 0;
                }

                if ($activeFilter === 'revenue') {
                    $categoryData[$category->name] += $revenue;
                } else {
                    $categoryData[$category->name] += $qty;
                }
            }
        }

        // Urutkan dari yang paling besar (Ranking)
        arsort($categoryData);

        // Ambil Top 5 Kategori saja agar grafik tidak kepenuhan/jelek
        $topCategories = array_slice($categoryData, 0, 5);

        return [
            'datasets' => [
                [
                    'label' => $activeFilter === 'revenue' ? 'Total Pendapatan (Rp)' : 'Total Terjual (Pcs)',
                    'data' => array_values($topCategories),
                    'backgroundColor' => ['#f59e0b', '#3b82f6', '#10b981', '#ef4444', '#8b5cf6'], // Warna-warni
                ],
            ],
            'labels' => array_keys($topCategories),
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Grafik Batang
    }
}