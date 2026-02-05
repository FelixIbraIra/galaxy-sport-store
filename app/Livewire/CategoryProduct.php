<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

class CategoryProduct extends Component
{
    use WithPagination;

    public $category; // Kategori Utama (misal: Football)
    public $activeChildId = null; // Filter Sub-Kategori Aktif

    public function mount($category)
    {
        $this->category = $category;
    }

    public function selectCategory($childId)
    {
        $this->activeChildId = $childId;
        $this->resetPage(); // Reset ke halaman 1 saat ganti filter
    }

    public function render()
    {
        // 1. Ambil semua Anak dari Kategori Utama ini
        $children = $this->category->children;

        // 2. Query Produk (Mulai dari Produk Aktif)
        $products = Product::query()
            ->with('categories') // <--- INI PENTING BIAR RINGAN
            ->where('is_active', true);
        // --- PERUBAHAN LOGIKA FILTER (MANY-TO-MANY) ---
        
        if ($this->activeChildId) {
            // KASUS A: User memilih Sub-Kategori Spesifik (misal: Klik "Shoes")
            // Cari produk yang PUNYA relasi ke kategori ID Shoes
            $products->whereHas('categories', function ($query) {
                $query->where('categories.id', $this->activeChildId);
            });
            
        } else {
            // KASUS B: User memilih "ALL" (Belum ada filter)
            // Tampilkan semua produk yang punya relasi ke Football ATAU anak-anaknya
            
            // Kumpulkan ID Football + ID Anak-anaknya
            $allCategoryIds = $children->pluck('id')->push($this->category->id);
            
            $products->whereHas('categories', function ($query) use ($allCategoryIds) {
                $query->whereIn('categories.id', $allCategoryIds);
            });
        }

        return view('livewire.category-product', [
            'products' => $products->latest()->paginate(12),
            'children' => $children
        ]);
    }
}