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
        return $this->belongsToMany(Category::class);
    }

    /**
     * Product punya banyak gambar
     */
    // public function images()
    // {
    //     return $this->hasMany(ProductImage::class);
    // }
}
