<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// IMPORT
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\ProductImage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'base_price',
        'is_active',
    ];

    /**
     * Product punya banyak variant (size)
     */
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    /**
     * Product bisa masuk banyak kategori
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_category', 'product_id', 'category_id');
    }
    public function index()
    {
        $products = Product::with(['variants', 'categories'])
            ->where('is_active', true)
            ->get();

        return view('products.index', compact('products'));
    }

    /**
     * Product punya banyak gambar
     */
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function getThumbnailAttribute()
    {
        return $this->images()->first()?->image_path;
    }
}
