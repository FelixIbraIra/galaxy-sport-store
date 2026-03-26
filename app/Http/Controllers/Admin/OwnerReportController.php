<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // Package PDF
use Carbon\Carbon;

class OwnerReportController extends Controller
{
    public function downloadPdf()
    {
        // Pastikan hanya owner yang bisa akses URL ini
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Akses Ditolak');
        }

        $validStatuses = ['paid', 'shipped', 'on_delivery', 'completed'];

        // 1. Data Ringkasan (Dari OwnerRevenueOverview)
        $totalRevenue = Order::whereIn('status', $validStatuses)->sum('total_amount');
        $totalOrders = Order::whereIn('status', $validStatuses)->count();
        $totalProductsSold = OrderItem::whereHas('order', function ($query) use ($validStatuses) {
            $query->whereIn('status', $validStatuses);
        })->sum('quantity');

        // 2. Data Top 5 Produk (Dari OwnerTopProducts)
        $topProducts = Product::query()
            ->leftJoin('product_variants', 'products.id', '=', 'product_variants.product_id')
            ->leftJoin('order_items', 'product_variants.id', '=', 'order_items.product_variant_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $validStatuses)
            ->select(
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        // 3. Data Top 5 Pelanggan (Dari OwnerTopCustomers)
        $topCustomers = User::query()
            ->where('role', 'buyer')
            ->withSum(['orders as total_spent' => function ($query) use ($validStatuses) {
                $query->whereIn('status', $validStatuses);
            }], 'total_amount')
            ->withCount(['orders as total_orders' => function ($query) use ($validStatuses) {
                $query->whereIn('status', $validStatuses);
            }])
            ->having('total_spent', '>', 0)
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        // 4. Data Top 5 Kategori (Meniru logika dari OwnerCategoryChart)
        $orderItemsForCategory = OrderItem::with(['productVariant.product.categories'])
            ->whereHas('order', function ($query) use ($validStatuses) {
                $query->whereIn('status', $validStatuses);
            })
            ->get();

        $categoryStats = [];

        foreach ($orderItemsForCategory as $item) {
            $categories = $item->productVariant->product->categories ?? [];
            $revenue = $item->quantity * $item->price;
            $qty = $item->quantity;

            foreach ($categories as $category) {
                if (!isset($categoryStats[$category->name])) {
                    $categoryStats[$category->name] = [
                        'name' => $category->name,
                        'revenue' => 0,
                        'qty' => 0,
                    ];
                }
                // Tambahkan pendapatan dan qty ke kategori tersebut
                $categoryStats[$category->name]['revenue'] += $revenue;
                $categoryStats[$category->name]['qty'] += $qty;
            }
        }

        // Urutkan kategori dari pendapatan terbesar ke terkecil
        usort($categoryStats, function ($a, $b) {
            return $b['revenue'] <=> $a['revenue'];
        });

        // Ambil Top 5 saja
        $topCategories = array_slice($categoryStats, 0, 5);


        // 👇 JANGAN LUPA: Tambahkan 'topCategories' ke dalam array $data yang dikirim ke PDF
        $data = [
            'date' => Carbon::now()->format('d F Y'),
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'totalProductsSold' => $totalProductsSold,
            'topProducts' => $topProducts,
            'topCustomers' => $topCustomers,
            'topCategories' => $topCategories, // <-- Ini tambahan barunya
        ];


        // Generate PDF
        $pdf = Pdf::loadView('pdf.owner_report', $data);
        
        // Atur ukuran kertas ke A4
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream('Laporan_Finansial_Galaxy_Sport_' . Carbon::now()->format('d_M_Y') . '.pdf');    
    }
}