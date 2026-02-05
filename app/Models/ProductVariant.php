<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'size',
        'stock',
        'sku',
        'weight',
    ];

    // RELATIONSHIP

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Mengecek apakah stok sudah mencapai batas minimum (misal: 5)
     */
    public function isLowStock(int $threshold = 5): bool
    {
        return $this->stock <= $threshold;
    }

    /**
     * Memberikan label warna untuk status stok di tampilan admin
     */
    public function getStockStatusLabel(): string
    {
        if ($this->stock <= 0) return 'Habis';
        if ($this->isLowStock()) return 'Menipis';
        return 'Tersedia';
    }
}
