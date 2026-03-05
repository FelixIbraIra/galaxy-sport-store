<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address_snapshot',
        'shipping_cost',
        'subtotal',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'address_snapshot' => 'array',
    ];

    // ==================
    // RELATIONSHIPS
    // ==================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }
    public function orderReturn()
    {
        return $this->hasOne(OrderReturn::class);
    }
}

