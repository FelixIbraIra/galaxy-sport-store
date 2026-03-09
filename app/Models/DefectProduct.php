<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefectProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_variant_id',
        'order_return_id',
        'quantity',
        'reason',
    ];

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function orderReturn()
    {
        return $this->belongsTo(OrderReturn::class);
    }
}