<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // 1. Menampilkan Halaman Depan / Semua Produk
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Product::with('categories')->where('is_active', true);

        if ($search) {
            // Jika ada pencarian
            $products = $query->where('name', 'like', '%' . $search . '%')
                            ->latest()
                            ->paginate(12); // Tampilkan banyak karena ini halaman hasil
            
            // Kirim ke view baru 'front.all_products'
            return view('front.all_products', compact('products', 'search'));
        }

        // Jika tidak ada pencarian, tampilkan Home seperti biasa
        $products = $query->latest()->simplePaginate(5);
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
