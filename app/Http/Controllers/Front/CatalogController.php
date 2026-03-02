<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
  // 1. Menampilkan Halaman Depan / Semua Produk (dan Hasil Pencarian)
    public function index(Request $request)
    {
        // Tangkap semua parameter dari URL
        $search = $request->input('search');
        $categoryFilter = $request->input('category');
        $sort = $request->input('sort');

        // Jika ada SALAH SATU dari parameter ini, arahkan ke halaman hasil pencarian
        if ($request->filled('search') || $request->filled('category') || $request->filled('sort')) {
            
            $query = Product::with('categories')->where('is_active', true);

            // 1. Filter Pencarian Teks
            if ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            }

            // 2. Filter Kategori (Logika Hierarki)
            if ($categoryFilter) {
                $cat = Category::where('slug', $categoryFilter)->first();
                if ($cat) {
                    $categoryIds = $cat->children()->pluck('id')->merge([$cat->id]);
                    $query->whereHas('categories', function($q) use ($categoryIds) {
                        $q->whereIn('categories.id', $categoryIds);
                    });
                }
            }

            // 3. Logika Sortir (Urutan)
            if ($sort === 'price_asc') {
                $query->orderBy('base_price', 'asc');
            } elseif ($sort === 'price_desc') {
                $query->orderBy('base_price', 'desc');
            } else {
                $query->latest(); // Default: Terbaru
            }

            // Eksekusi data produk utama
            $products = $query->paginate(12);
            // 1. Ambil semua kategori Bapak dan sertakan relasi Anaknya
            $categories = Category::whereNull('parent_id')->with('children')->get();

            // 2. Looping setiap kategori bapak untuk dihitung isinya
            foreach ($categories as $cat) {
                // Kumpulkan ID bapak dan ID semua anaknya
                $categoryIds = $cat->children->pluck('id')->merge([$cat->id]);

                // Hitung jumlah produk yang terhubung ke ID tersebut
                $cat->products_count = Product::whereHas('categories', function($q) use ($categoryIds) {
                        $q->whereIn('categories.id', $categoryIds);
                    })
                    ->where('is_active', true)
                    // Jika ada pencarian, tambahkan filter namanya
                    ->when($search, function($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    })
                    ->count();
            }

            return view('front.all_products', compact('products', 'search', 'categories'));
        }

        // ==========================================
        // Jika tidak ada pencarian sama sekali, 
        // Tampilkan halaman Home biasa
        // ==========================================
        $products = Product::with('categories')->where('is_active', true)->latest()->simplePaginate(5);
        $categories = Category::all();
        $banner = Banner::where('is_active', true)->latest()->get();

        return view('front.home', compact('products', 'categories', 'banner'));
    }

    // 2. Menampilkan Produk per Kategori (Hierarki)
    public function category($slug)
    {
        // Cari kategori berdasarkan slug
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // LOGIKA HIERARKI:
        // Jika user klik "Football" (Parent), kita harus tampilkan produk
        // dari "Football" DAN anak-anaknya (Shoes, Jersey, dll).
        
        // Ambil ID kategori ini dan ID semua anaknya
        $categoryIds = $category->children()->pluck('id')->merge([$category->id]);

        $products = Product::whereHas('categories', function($q) use ($categoryIds) {
            $q->whereIn('categories.id', $categoryIds);
        })
        ->where('is_active', true)
        ->simplePaginate(12);

        return view('front.category', compact('category', 'products'));
    }

    // 3. Menampilkan Detail Produk
    public function product($slug)
    {
        // Tambahkan 'categories' di eager loading agar pengambilan ID kategori untuk Related Products tidak memicu query tambahan
        $product = Product::with([
            'categories', 
            'variants' => function($q) {
                $q->where('stock', '>', 0);
            }
        ])
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

        // Related Products: Tambahkan with('categories') juga agar performa tetap terjaga di view
        $relatedProducts = Product::with('categories')
            ->whereHas('categories', function($q) use ($product) {
                $q->whereIn('categories.id', $product->categories->pluck('id'));
            })
            ->where('id', '!=', $product->id)
            ->where('is_active', true) // Pastikan hanya produk aktif yang muncul di related
            ->take(4)
            ->get();

        return view('front.product_detail', compact('product', 'relatedProducts'));
    }
}
