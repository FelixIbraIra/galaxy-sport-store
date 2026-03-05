<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'courier',
        'tracking_number',
        'shipped_at',
        'delivered_at',
        'courier_id',
        'proof_of_delivery',
        'delivery_notes',
    ];

    protected $casts = [
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // ==================
    // RELATIONSHIPS
    // ==================

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
        public function courierUser()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }
}

