<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

class CategoryProduct extends Component
{
    public $sortBy = 'latest';
    use WithPagination;

    public $category;        // Kategori Utama Object
    public $activeChildId = null; // ID untuk Query Database
    
    // 1. TAMBAHKAN INI: Variabel penampung Query String URL
    public $subSlug = null; 

    // 2. TAMBAHKAN INI: Agar Livewire membaca/menulis ke URL browser
    protected $queryString = [
        'subSlug' => ['except' => '', 'as' => 'subcategory'], // di URL jadi ?subcategory=...
        'sortBy' => ['except' => 'latest'] 
    ];

    public function mount($category)
    {
        $this->category = $category;

        // 3. LOGIKA PENERJEMAH (Slug URL -> ID Database)
        if ($this->subSlug) {
            // Cari anak kategori yang slug-nya sama dengan URL
            $child = $this->category->children->where('slug', $this->subSlug)->first();
            
            if ($child) {
                $this->activeChildId = $child->id;
            } else {
                // Kalau slug ngawur/tidak ketemu, reset.
                $this->subSlug = null; 
            }
        }
    }

    public function selectCategory($childId)
    {
        if ($childId) {
            $this->activeChildId = $childId;
            
            // Update URL Slug saat tombol diklik
            $child = $this->category->children->find($childId);
            $this->subSlug = $child ? $child->slug : null;
        } else {
            // Reset (Klik All Collection)
            $this->activeChildId = null;
            $this->subSlug = null;
        }

        $this->resetPage(); 
    }

    public function render()
    {
        $children = $this->category->children;

        $products = Product::query()
            ->with('categories') 
            ->where('is_active', true);
        
        // Filter Logic (Sama seperti punyamu)
        if ($this->activeChildId) {
            $products->whereHas('categories', function ($query) {
                $query->where('categories.id', $this->activeChildId);
            });
        } else {
            $allCategoryIds = $children->pluck('id')->push($this->category->id);
            $products->whereHas('categories', function ($query) use ($allCategoryIds) {
                $query->whereIn('categories.id', $allCategoryIds);
            });
        }
        
        if ($this->sortBy === 'price_asc') {
            $products->orderBy('base_price', 'asc');
        } elseif ($this->sortBy === 'price_desc') {
            $products->orderBy('base_price', 'desc');
        } else {
            $products->latest();
        }

        return view('livewire.category-product', [
            'products' => $products->latest()->paginate(12),
            'children' => $children
        ]);
    }
}