<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'is_active',
    ];

    // ======================
    // SELF RELATIONSHIP
    // ======================

    // Parent category (Football)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Child categories (Shoes, Jersey, dll)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // ======================
    // PRODUCT RELATIONSHIP
    // ======================

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_category');
    }
}
